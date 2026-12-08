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
            @php
                $hasGalleryImages = ! empty($initialGalleryImages);
                $hasMultipleGalleryImages = count($initialGalleryImages) > 1;
                $primaryGalleryImage = $initialGalleryImages[0] ?? null;
            @endphp
            <div class="tw-pd-gallery" data-pd-gallery>
                <div class="tw-pd-thumbs-wrap">
                    <div class="tw-pd-thumbs" data-pd-thumbs role="list" aria-label="Product thumbnails">
                        @if ($hasGalleryImages)
                            @foreach ($initialGalleryImages as $imgIndex => $imgUrl)
                                <button type="button"
                                        class="tw-pd-thumb {{ $imgIndex === 0 ? 'is-active' : '' }}"
                                        data-pd-thumb
                                        data-pd-index="{{ $imgIndex }}"
                                        data-pd-src="{{ $imgUrl }}"
                                        aria-label="View image {{ $imgIndex + 1 }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $product->display_name }} view {{ $imgIndex + 1 }}" loading="lazy">
                                </button>
                            @endforeach
                        @else
                            <div class="tw-pd-thumb is-active tw-pd-thumb--placeholder" data-pd-thumb-placeholder>
                                <i class="bi bi-bag" aria-hidden="true"></i>
                            </div>
                        @endif
                    </div>

                    <button type="button"
                            class="tw-pd-thumb tw-pd-thumb--360 {{ $hasMultipleGalleryImages ? '' : 'd-none' }}"
                            data-pd-rotate-btn
                            title="Cycle product views"
                            aria-label="Cycle product views">
                        <span class="tw-pd-360-label">360°</span>
                        <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="tw-pd-stage">
                    <span class="tw-pd-stage-badge {{ $initialPricing['discount_percent'] ? '' : 'd-none' }}" data-pd-stage-badge>
                        {{ $initialPricing['discount_percent'] ? '-'.$initialPricing['discount_percent'].'%' : '' }}
                    </span>

                    <div class="tw-pd-stage-actions">
                        <button type="button" class="tw-pd-circle-btn" data-pd-wishlist aria-label="Add {{ $product->display_name }} to wishlist" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="tw-pd-circle-btn" data-pd-share aria-label="Share {{ $product->display_name }}" title="Copy product link">
                            <i class="bi bi-share" aria-hidden="true"></i>
                        </button>
                    </div>

                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-prev {{ $hasMultipleGalleryImages ? '' : 'd-none' }}" data-pd-prev aria-label="Previous image">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="tw-pd-stage-nav tw-pd-stage-next {{ $hasMultipleGalleryImages ? '' : 'd-none' }}" data-pd-next aria-label="Next image">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>

                    <div class="tw-pd-main-media">
                        <img src="{{ $primaryGalleryImage ?? '' }}"
                             alt="{{ $product->display_name }}"
                             class="tw-pd-main-img {{ $hasGalleryImages ? '' : 'd-none' }}"
                             data-pd-main-img>
                        <div class="tw-pd-main-placeholder {{ $hasGalleryImages ? 'd-none' : '' }}" data-pd-main-placeholder aria-hidden="true">
                            <i class="bi bi-bag"></i>
                        </div>
                    </div>

                    <div class="tw-pd-dots {{ $hasMultipleGalleryImages ? '' : 'd-none' }}" data-pd-dots role="tablist" aria-label="Product image indicators">
                        @foreach ($initialGalleryImages as $imgIndex => $imgUrl)
                            <button type="button"
                                    class="tw-pd-dot {{ $imgIndex === 0 ? 'is-active' : '' }}"
                                    data-pd-dot
                                    data-pd-index="{{ $imgIndex }}"
                                    aria-label="Go to image {{ $imgIndex + 1 }}"></button>
                        @endforeach
                    </div>

                    <button type="button"
                            class="tw-pd-zoom-btn {{ $hasGalleryImages ? '' : 'd-none' }}"
                            data-pd-zoom-open
                            aria-label="Expand image"
                            title="View full image">
                        <i class="bi bi-fullscreen" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <!-- Column 2: Product Information & Purchase Controls -->
            <div class="tw-pd-info">
                <div class="tw-pd-brand-row d-flex align-items-center justify-content-between">
                    <span class="tw-pd-brand">{{ $product->brand?->name_en ?: 'TrendWear' }}</span>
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
                        <span class="tw-pd-price" data-pd-price>{{ $initialPricing['formatted_display_price'] }}</span>
                        <span class="tw-pd-compare-price {{ $initialPricing['formatted_compare_price'] ? '' : 'd-none' }}" data-pd-compare-price>{{ $initialPricing['formatted_compare_price'] ?? '' }}</span>
                        <span class="tw-pd-off-pill {{ $initialPricing['discount_percent'] ? '' : 'd-none' }}" data-pd-off-pill>{{ $initialPricing['discount_percent'] ? $initialPricing['discount_percent'].'% OFF' : '' }}</span>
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
                            <span class="tw-pd-option-label">Color: <strong class="tw-pd-color-label-text" data-pd-color-label>{{ $selectedColor['name'] ?? $productColors[0]['name'] }}</strong></span>
                        </div>

                        <div class="tw-pd-color-list">
                            @foreach ($productColors as $colorItem)
                                @php
                                    $isColorActive = $selectedColorId === $colorItem['id'];
                                @endphp
                                <button type="button"
                                        class="tw-pd-color-card {{ $isColorActive ? 'is-active' : '' }}"
                                        data-pd-color
                                        data-color-id="{{ $colorItem['id'] }}"
                                        data-color-name="{{ $colorItem['name'] }}"
                                        data-color-code="{{ $colorItem['code'] }}"
                                        title="{{ $colorItem['name'] }}"
                                        aria-label="{{ $colorItem['name'] }}"
                                        aria-pressed="{{ $isColorActive ? 'true' : 'false' }}">
                                    @if (! empty($colorItem['cover_image_url']))
                                        <img src="{{ $colorItem['cover_image_url'] }}" alt="{{ $colorItem['name'] }}" class="tw-pd-color-img">
                                        <span class="tw-pd-color-badge-dot" style="background-color: {{ $colorItem['code'] }};" aria-hidden="true"></span>
                                    @else
                                        <span class="tw-pd-color-dot" style="background-color: {{ $colorItem['code'] }};"></span>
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
                            <span class="tw-pd-option-label">Size: <strong data-pd-size-label>{{ $selectedSize['display_label'] ?? $productSizes[0]['display_label'] }}</strong></span>
                            <button type="button" class="tw-pd-size-guide-link" data-pd-jump-tab="size-guide">
                                <i class="bi bi-rulers" aria-hidden="true"></i>
                                <span>Size Guide</span>
                            </button>
                        </div>

                        <div class="tw-pd-size-list">
                            @foreach ($productSizes as $sizeItem)
                                @php
                                    $isSizeAvailable = empty($availableSizeIdsForSelectedColor) || in_array($sizeItem['id'], $availableSizeIdsForSelectedColor, true);
                                    $isSizeActive = $selectedSizeId === $sizeItem['id'];
                                @endphp
                                <button type="button"
                                        class="tw-pd-size-btn {{ $isSizeActive ? 'is-active' : '' }} {{ ! $isSizeAvailable ? 'is-unavailable' : '' }}"
                                        data-pd-size
                                        data-size-id="{{ $sizeItem['id'] }}"
                                        data-size-code="{{ $sizeItem['code'] }}"
                                        data-size-label="{{ $sizeItem['display_label'] }}"
                                        title="{{ $sizeItem['name'] }}"
                                        aria-pressed="{{ $isSizeActive ? 'true' : 'false' }}"
                                        @disabled(! $isSizeAvailable)>{{ $sizeItem['code'] }}</button>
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
            @php
                $estimatedDeliveryDate = now()->addDays(4)->format('j M');
                $returnDays = (int) ($product->return_period_days ?: 7);
                $sellerName = $product->brand?->name_en ?: 'TrendWear Official';
                $isFreeDelivery = (bool) $product->is_free_shipping || (float) $initialPricing['display_price'] >= 999;
            @endphp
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
                                        <strong class="tw-pd-delivery-date">{{ $estimatedDeliveryDate }}</strong>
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
                                        <strong @class([
                                            'tw-pd-hl-val',
                                            'text-capitalize' => ! empty($highlight['is_color']),
                                        ]) @if (! empty($highlight['is_color'])) data-pd-highlight-color @endif>{{ $highlight['value'] }}</strong>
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
                            <img src="{{ $primaryGalleryImage ?? '' }}"
                                 alt="{{ $product->display_name }} preview"
                                 class="{{ $hasGalleryImages ? '' : 'd-none' }}"
                                 data-pd-desc-img
                                 loading="lazy">
                            <div class="tw-pd-desc-placeholder {{ $hasGalleryImages ? 'd-none' : '' }}" data-pd-desc-placeholder aria-hidden="true">
                                <i class="bi bi-bag"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Specifications -->
                <div class="tw-pd-tab-panel" data-pd-panel="specifications">
                    <h2 class="tw-pd-panel-heading">Product Specifications</h2>
                    <div class="tw-pd-spec-grid">
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Product Name</span>
                            <span class="tw-pd-spec-val">{{ $product->display_name }}</span>
                        </div>
                        <div class="tw-pd-spec-row">
                            <span class="tw-pd-spec-key">Brand</span>
                            <span class="tw-pd-spec-val">{{ $product->brand?->name_en ?: 'TrendWear' }}</span>
                        </div>
                        @if (! empty($productColors))
                            <div class="tw-pd-spec-row">
                                <span class="tw-pd-spec-key">Available Colors</span>
                                <span class="tw-pd-spec-val text-capitalize">{{ collect($productColors)->pluck('name')->implode(', ') }}</span>
                            </div>
                        @endif
                        @if (! empty($productSizes))
                            <div class="tw-pd-spec-row">
                                <span class="tw-pd-spec-key">Available Sizes</span>
                                <span class="tw-pd-spec-val">{{ collect($productSizes)->pluck('code')->implode(', ') }}</span>
                            </div>
                        @endif
                        @foreach ($product->attributeValues as $attrVal)
                            @if ($attrVal->attribute?->name && filled($attrVal->attribute_value))
                                <div class="tw-pd-spec-row">
                                    <span class="tw-pd-spec-key">{{ $attrVal->attribute->name }}</span>
                                    <span class="tw-pd-spec-val">{{ $attrVal->attribute_value }}</span>
                                </div>
                            @endif
                        @endforeach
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
                                        <h3 class="tw-pd-rel-name" title="{{ $related->display_name }}">
                                            <a href="{{ $related->details_url }}" data-card-link>{{ $related->display_name }}</a>
                                        </h3>
                                        @if (! empty($related->display_colors))
                                            <div class="tw-tp-colors" data-card-colors>
                                                <div class="tw-tp-color-dots" role="group" aria-label="Available colors for {{ $related->display_name }}">
                                                    @foreach ($related->display_colors as $relColor)
                                                        @php
                                                            $isRelColorActive = ($related->primary_color['id'] ?? null) === $relColor['id'];
                                                        @endphp
                                                        <button type="button"
                                                                class="tw-tp-color-dot {{ $isRelColorActive ? 'is-active' : '' }}"
                                                                style="background-color: {{ $relColor['code'] }};"
                                                                title="{{ $relColor['name'] }}"
                                                                aria-label="{{ $relColor['name'] }}"
                                                                aria-pressed="{{ $isRelColorActive ? 'true' : 'false' }}"
                                                                data-card-color-swatch
                                                                data-color-id="{{ $relColor['id'] }}"
                                                                data-color-name="{{ $relColor['name'] }}"
                                                                data-color-image="{{ $relColor['cover_image_url'] ?? '' }}"
                                                                data-color-url="{{ route('product.details', ['identifier' => $related->slug ?: $related->id, 'color' => $relColor['id']]) }}">
                                                        </button>
                                                    @endforeach
                                                </div>
                                                <span class="tw-tp-color-name" data-card-color-name>{{ $related->primary_color['name'] ?? $related->display_colors[0]['name'] }}</span>
                                            </div>
                                        @endif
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
            <img src="{{ $primaryGalleryImage ?? '' }}"
                 alt="{{ $product->display_name }}"
                 class="tw-pd-lightbox-img {{ $hasGalleryImages ? '' : 'd-none' }}"
                 data-pd-lightbox-img>
        </div>
    </div>

    <script type="application/json" data-pd-config>{!! json_encode($productDetailPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/page-js/product-details.js') }}?v={{ time() }}"></script>
@endpush
