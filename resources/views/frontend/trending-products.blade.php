@extends('frontend.layouts.FrontendLayout')

@section('content')
<div class="tw-tpc-page" data-tpc-page data-max-price="{{ $maxPriceFilter }}">

    <!-- Top Dark Hero Header -->
    <section class="tw-tpc-hero" aria-label="Trending Products Banner">
        @if (file_exists(public_path('assets/img/banner-image/trending-hero-bg.png')))
            <img src="{{ asset('assets/img/banner-image/trending-hero-bg.png') }}"
                 alt=""
                 class="tw-tpc-hero-bg"
                 aria-hidden="true">
        @endif
        <div class="tw-tpc-hero-scrim" aria-hidden="true"></div>

        <div class="container-fluid px-2 px-md-3 tw-tpc-hero-inner">
            <nav class="tw-tpc-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span>Trending Products</span>
            </nav>

            <div class="tw-tpc-hero-title-row">
                <h1 class="tw-tpc-hero-title">Trending Products</h1>
                <span class="tw-tpc-hero-dash" aria-hidden="true"></span>
            </div>

            <p class="tw-tpc-hero-subtitle">Explore our most popular and in-demand products</p>
        </div>
    </section>

    <!-- Main 2-Column Catalog Area -->
    <section class="tw-tpc-body">
        <div class="container-fluid px-2 px-md-3">
            <div class="tw-tpc-layout">

                <!-- Mobile Sidebar Backdrop -->
                <div class="tw-tpc-backdrop" data-tpc-backdrop></div>

                <!-- Left Sidebar: Filters -->
                <aside class="tw-tpc-sidebar" data-tpc-sidebar aria-label="Product Filters">
                    <div class="tw-tpc-filter-card">
                        <div class="tw-tpc-filter-head">
                            <div class="tw-tpc-filter-head-left">
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Filters</span>
                            </div>
                            <div class="tw-tpc-filter-head-actions">
                                <button type="button" class="tw-tpc-clear-btn" data-tpc-clear>Clear All</button>
                                <button type="button" class="tw-tpc-close-drawer d-lg-none" data-tpc-close-filters aria-label="Close filters">
                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        @if ($filterCategories->isNotEmpty())
                            <div class="tw-tpc-filter-group is-open" data-tpc-group>
                                <button type="button" class="tw-tpc-group-toggle" data-tpc-group-toggle aria-expanded="true">
                                    <span>Category</span>
                                    <i class="bi bi-chevron-up" aria-hidden="true"></i>
                                </button>
                                <div class="tw-tpc-group-body">
                                    <div class="tw-tpc-check-list">
                                        @foreach ($filterCategories as $catIndex => $category)
                                            @php
                                                $catName = app()->getLocale() === 'ar'
                                                    ? ($category->name_ar ?: $category->name_en)
                                                    : $category->name_en;
                                            @endphp
                                            <label @class([
                                                'tw-tpc-check-item',
                                                'tw-tpc-extra-cat d-none' => $catIndex >= 5,
                                            ])>
                                                <span class="tw-tpc-check-left">
                                                    <input type="checkbox"
                                                           class="tw-tpc-checkbox"
                                                           value="{{ $category->id }}"
                                                           data-filter-category>
                                                    <span class="tw-tpc-check-label">{{ $catName }}</span>
                                                </span>
                                                <span class="tw-tpc-check-count">({{ number_format($category->products_count) }})</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    @if ($filterCategories->count() > 5)
                                        <button type="button" class="tw-tpc-view-more-btn" data-tpc-view-more>
                                            + View More
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Price Range Filter -->
                        <div class="tw-tpc-filter-group is-open" data-tpc-group>
                            <button type="button" class="tw-tpc-group-toggle" data-tpc-group-toggle aria-expanded="true">
                                <span>Price Range</span>
                                <i class="bi bi-chevron-up" aria-hidden="true"></i>
                            </button>
                            <div class="tw-tpc-group-body">
                                <div class="tw-tpc-range-wrap">
                                    <div class="tw-tpc-range-track">
                                        <div class="tw-tpc-range-fill" data-tpc-range-fill></div>
                                    </div>
                                    <input type="range"
                                           class="tw-tpc-range-input"
                                           min="0"
                                           max="{{ $maxPriceFilter }}"
                                           step="50"
                                           value="0"
                                           aria-label="Minimum price"
                                           data-tpc-range-min>
                                    <input type="range"
                                           class="tw-tpc-range-input"
                                           min="0"
                                           max="{{ $maxPriceFilter }}"
                                           step="50"
                                           value="{{ $maxPriceFilter }}"
                                           aria-label="Maximum price"
                                           data-tpc-range-max>
                                </div>

                                <div class="tw-tpc-price-inputs">
                                    <div class="tw-tpc-price-box">
                                        <span>₹</span>
                                        <input type="number"
                                               min="0"
                                               max="{{ $maxPriceFilter }}"
                                               value="0"
                                               aria-label="Minimum price value"
                                               data-tpc-input-min>
                                    </div>
                                    <span class="tw-tpc-price-sep">–</span>
                                    <div class="tw-tpc-price-box">
                                        <span>₹</span>
                                        <input type="number"
                                               min="0"
                                               max="{{ $maxPriceFilter }}"
                                               value="{{ $maxPriceFilter }}"
                                               aria-label="Maximum price value"
                                               data-tpc-input-max>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Discount Filter -->
                        <div class="tw-tpc-filter-group is-open" data-tpc-group>
                            <button type="button" class="tw-tpc-group-toggle" data-tpc-group-toggle aria-expanded="true">
                                <span>Discount</span>
                                <i class="bi bi-chevron-up" aria-hidden="true"></i>
                            </button>
                            <div class="tw-tpc-group-body">
                                <div class="tw-tpc-check-list">
                                    @foreach ([10, 25, 50] as $discountStep)
                                        <label class="tw-tpc-check-item">
                                            <span class="tw-tpc-check-left">
                                                <input type="checkbox"
                                                       class="tw-tpc-checkbox"
                                                       value="{{ $discountStep }}"
                                                       data-filter-discount>
                                                <span class="tw-tpc-check-label">{{ $discountStep }}% Off &amp; Above</span>
                                            </span>
                                            <span class="tw-tpc-check-count">({{ number_format($discountCounts[$discountStep] ?? 0) }})</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Brand Filter -->
                        @if ($brandCounts->isNotEmpty())
                            <div class="tw-tpc-filter-group" data-tpc-group>
                                <button type="button" class="tw-tpc-group-toggle" data-tpc-group-toggle aria-expanded="false">
                                    <span>Brand</span>
                                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                                </button>
                                <div class="tw-tpc-group-body">
                                    <div class="tw-tpc-check-list">
                                        @foreach ($brandCounts as $brandItem)
                                            <label class="tw-tpc-check-item">
                                                <span class="tw-tpc-check-left">
                                                    <input type="checkbox"
                                                           class="tw-tpc-checkbox"
                                                           value="{{ $brandItem['id'] }}"
                                                           data-filter-brand>
                                                    <span class="tw-tpc-check-label">{{ $brandItem['name'] }}</span>
                                                </span>
                                                <span class="tw-tpc-check-count">({{ number_format($brandItem['count']) }})</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </aside>

                <!-- Right Main Catalog Column -->
                <div class="tw-tpc-main">
                    <!-- Top Toolbar -->
                    <div class="tw-tpc-toolbar">
                        <div class="tw-tpc-toolbar-left">
                            <div class="tw-tpc-toolbar-title-row">
                                <h2 class="tw-tpc-toolbar-title">All Trending Products</h2>
                                <span class="tw-tpc-toolbar-dash" aria-hidden="true"></span>
                            </div>
                            <p class="tw-tpc-found-text" data-tpc-found-text>
                                {{ number_format($trendingProducts->count()) }}
                                {{ $trendingProducts->count() === 1 ? 'Product Found' : 'Products Found' }}
                            </p>
                        </div>

                        <div class="tw-tpc-toolbar-right">
                            <button type="button" class="tw-tpc-mobile-filter-btn d-lg-none" data-tpc-open-filters>
                                <i class="bi bi-funnel" aria-hidden="true"></i>
                                <span>Filters</span>
                            </button>

                            <div class="tw-tpc-sort-dropdown" data-tpc-sort-dropdown>
                                <input type="hidden" value="featured" data-tpc-sort>
                                <button type="button"
                                        class="tw-tpc-sort-trigger"
                                        data-tpc-sort-trigger
                                        aria-haspopup="listbox"
                                        aria-expanded="false">
                                    <span class="tw-tpc-sort-label">Sort By:</span>
                                    <span class="tw-tpc-sort-current" data-tpc-sort-current>Featured</span>
                                    <i class="bi bi-chevron-down tw-tpc-sort-chevron" aria-hidden="true"></i>
                                </button>

                                <ul class="tw-tpc-sort-menu" role="listbox" data-tpc-sort-menu aria-label="Sort products">
                                    <li role="option" aria-selected="true">
                                        <button type="button" class="tw-tpc-sort-option is-active" data-tpc-sort-option="featured">
                                            <span>Featured</span>
                                            <i class="bi bi-check2" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                    <li role="option" aria-selected="false">
                                        <button type="button" class="tw-tpc-sort-option" data-tpc-sort-option="price_asc">
                                            <span>Price: Low to High</span>
                                            <i class="bi bi-check2" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                    <li role="option" aria-selected="false">
                                        <button type="button" class="tw-tpc-sort-option" data-tpc-sort-option="price_desc">
                                            <span>Price: High to Low</span>
                                            <i class="bi bi-check2" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                    <li role="option" aria-selected="false">
                                        <button type="button" class="tw-tpc-sort-option" data-tpc-sort-option="discount_desc">
                                            <span>Discount: High to Low</span>
                                            <i class="bi bi-check2" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                    <li role="option" aria-selected="false">
                                        <button type="button" class="tw-tpc-sort-option" data-tpc-sort-option="newest">
                                            <span>Newest First</span>
                                            <i class="bi bi-check2" aria-hidden="true"></i>
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div class="tw-tpc-view-toggle" role="group" aria-label="Change product layout">
                                <button type="button"
                                        class="tw-tpc-view-btn is-active"
                                        data-tpc-view="grid"
                                        aria-label="Grid view"
                                        aria-pressed="true">
                                    <i class="bi bi-grid-fill" aria-hidden="true"></i>
                                </button>
                                <button type="button"
                                        class="tw-tpc-view-btn"
                                        data-tpc-view="list"
                                        aria-label="List view"
                                        aria-pressed="false">
                                    <i class="bi bi-list-ul" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    @if ($trendingProducts->isNotEmpty())
                        <div class="tw-tpc-grid" data-tpc-grid>
                            @foreach ($trendingProducts as $index => $product)
                                @php
                                    $productName = app()->getLocale() === 'ar'
                                        ? ($product->name_ar ?: $product->name_en)
                                        : $product->name_en;
                                @endphp
                                <article class="tw-tpc-card"
                                         data-tpc-card
                                         data-product-card
                                         data-index="{{ $index }}"
                                         data-id="{{ $product->id }}"
                                         data-category-id="{{ $product->category_id ?? '' }}"
                                         data-brand-id="{{ $product->brand_id ?? '' }}"
                                         data-price="{{ (float) $product->display_price }}"
                                         data-discount="{{ (int) ($product->discount_percent ?? 0) }}"
                                         data-featured="{{ $product->featured_product ? 1 : 0 }}">
                                    <div class="tw-tpc-media">
                                        @if ($product->discount_percent)
                                            <span class="tw-tpc-discount-badge">-{{ $product->discount_percent }}%</span>
                                        @endif

                                        <button type="button"
                                                class="tw-tpc-wishlist-btn"
                                                data-tpc-wishlist
                                                aria-label="Add {{ $productName }} to wishlist"
                                                aria-pressed="false">
                                            <i class="bi bi-heart" aria-hidden="true"></i>
                                        </button>

                                        <a href="{{ $product->details_url }}" class="tw-tpc-img-link" data-card-link aria-label="{{ $productName }}">
                                            @if ($product->display_image_url)
                                                <img src="{{ $product->display_image_url }}"
                                                     alt="{{ $productName }}"
                                                     class="tw-tpc-img"
                                                     data-card-img
                                                     data-default-src="{{ $product->display_image_url }}"
                                                     loading="lazy">
                                            @else
                                                <div class="tw-tpc-img-placeholder" aria-hidden="true">
                                                    <i class="bi bi-bag"></i>
                                                </div>
                                            @endif
                                        </a>
                                    </div>

                                    <div class="tw-tpc-card-body">
                                        <h3 class="tw-tpc-name" title="{{ $productName }}">
                                            <a href="{{ $product->details_url }}" data-card-link>{{ $productName }}</a>
                                        </h3>

                                        @if (! empty($product->display_colors))
                                            <div class="tw-tp-colors tw-tpc-colors" data-card-colors>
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

                                        <div class="tw-tpc-rating">
                                            <i class="fa-solid fa-star" aria-hidden="true"></i>
                                            <span class="tw-tpc-rating-text">{{ $product->meta_label }}</span>
                                        </div>

                                        <div class="tw-tpc-price-row">
                                            <span class="tw-tpc-price">{{ $product->formatted_display_price }}</span>
                                            @if ($product->formatted_compare_price)
                                                <span class="tw-tpc-old-price">{{ $product->formatted_compare_price }}</span>
                                            @endif
                                        </div>

                                        <button type="button"
                                                class="tw-tpc-cart-btn"
                                                data-tpc-add-cart
                                                data-product-id="{{ $product->id }}">
                                            <i class="bi bi-cart3" aria-hidden="true"></i>
                                            <span>Add to Cart</span>
                                        </button>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="tw-tp-empty tw-tp-empty-page d-none" data-tpc-empty>
                            <i class="bi bi-funnel" aria-hidden="true"></i>
                            <span>No trending products match your selected filters.</span>
                            <button type="button" class="tw-tp-back-btn border-0" data-tpc-clear>
                                <span>Clear All Filters</span>
                            </button>
                        </div>
                    @else
                        <div class="tw-tp-empty tw-tp-empty-page">
                            <i class="bi bi-box-seam" aria-hidden="true"></i>
                            <span>No trending products available right now.</span>
                            <a href="{{ route('index') }}" class="tw-tp-back-btn">
                                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                <span>Back to Home</span>
                            </a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const page = document.querySelector('[data-tpc-page]');
        if (!page) return;

        const maxPriceLimit = parseInt(page.getAttribute('data-max-price') || '10000', 10) || 10000;
        const grid = page.querySelector('[data-tpc-grid]');
        const cards = Array.from(page.querySelectorAll('[data-tpc-card]'));
        const foundTextEl = page.querySelector('[data-tpc-found-text]');
        const emptyEl = page.querySelector('[data-tpc-empty]');

        const categoryInputs = Array.from(page.querySelectorAll('[data-filter-category]'));
        const discountInputs = Array.from(page.querySelectorAll('[data-filter-discount]'));
        const brandInputs = Array.from(page.querySelectorAll('[data-filter-brand]'));

        const rangeMin = page.querySelector('[data-tpc-range-min]');
        const rangeMax = page.querySelector('[data-tpc-range-max]');
        const inputMin = page.querySelector('[data-tpc-input-min]');
        const inputMax = page.querySelector('[data-tpc-input-max]');
        const rangeFill = page.querySelector('[data-tpc-range-fill]');
        const sortSelect = page.querySelector('[data-tpc-sort]');
        const sortDropdown = page.querySelector('[data-tpc-sort-dropdown]');
        const sortTrigger = page.querySelector('[data-tpc-sort-trigger]');
        const sortCurrentLabel = page.querySelector('[data-tpc-sort-current]');
        const sortOptions = Array.from(page.querySelectorAll('[data-tpc-sort-option]'));

        const setSortValue = function (val, shouldApply) {
            if (!sortSelect) return;
            sortSelect.value = val;

            sortOptions.forEach(function (optBtn) {
                const isSelected = optBtn.getAttribute('data-tpc-sort-option') === val;
                optBtn.classList.toggle('is-active', isSelected);
                const li = optBtn.closest('li');
                if (li) {
                    li.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                }
                if (isSelected && sortCurrentLabel) {
                    const textSpan = optBtn.querySelector('span');
                    if (textSpan) {
                        sortCurrentLabel.textContent = textSpan.textContent;
                    }
                }
            });

            if (shouldApply) {
                applyFiltersAndSort();
            }
        };

        const toggleSortMenu = function (open) {
            if (!sortDropdown || !sortTrigger) return;
            sortDropdown.classList.toggle('is-open', open);
            sortTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        const updateRangeFill = function () {
            if (!rangeMin || !rangeMax || !rangeFill) return;
            const minVal = parseFloat(rangeMin.value) || 0;
            const maxVal = parseFloat(rangeMax.value) || maxPriceLimit;
            const leftPct = (minVal / maxPriceLimit) * 100;
            const rightPct = (maxVal / maxPriceLimit) * 100;

            rangeFill.style.left = leftPct + '%';
            rangeFill.style.width = Math.max(0, rightPct - leftPct) + '%';
        };

        const applyFiltersAndSort = function () {
            const selectedCategories = categoryInputs.filter(function (i) { return i.checked; }).map(function (i) { return i.value; });
            const selectedDiscounts = discountInputs.filter(function (i) { return i.checked; }).map(function (i) { return parseInt(i.value, 10); });
            const selectedBrands = brandInputs.filter(function (i) { return i.checked; }).map(function (i) { return i.value; });
            const minPrice = rangeMin ? parseFloat(rangeMin.value) || 0 : 0;
            const maxPrice = rangeMax ? parseFloat(rangeMax.value) || maxPriceLimit : maxPriceLimit;
            const minDiscountRequired = selectedDiscounts.length > 0 ? Math.min.apply(null, selectedDiscounts) : 0;

            let visibleCount = 0;

            cards.forEach(function (card) {
                const catId = card.getAttribute('data-category-id') || '';
                const brandId = card.getAttribute('data-brand-id') || '';
                const price = parseFloat(card.getAttribute('data-price') || '0');
                const discount = parseInt(card.getAttribute('data-discount') || '0', 10);

                const matchCategory = selectedCategories.length === 0 || selectedCategories.includes(catId);
                const matchBrand = selectedBrands.length === 0 || selectedBrands.includes(brandId);
                const matchPrice = price >= minPrice && price <= maxPrice;
                const matchDiscount = minDiscountRequired === 0 || discount >= minDiscountRequired;

                const isVisible = matchCategory && matchBrand && matchPrice && matchDiscount;
                card.classList.toggle('d-none', !isVisible);
                if (isVisible) {
                    visibleCount++;
                }
            });

            if (grid && sortSelect) {
                const sortBy = sortSelect.value;
                const sortedCards = cards.slice().sort(function (a, b) {
                    if (sortBy === 'price_asc') {
                        return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
                    }
                    if (sortBy === 'price_desc') {
                        return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
                    }
                    if (sortBy === 'discount_desc') {
                        return parseInt(b.getAttribute('data-discount'), 10) - parseInt(a.getAttribute('data-discount'), 10);
                    }
                    if (sortBy === 'newest') {
                        return parseInt(b.getAttribute('data-id'), 10) - parseInt(a.getAttribute('data-id'), 10);
                    }
                    return parseInt(a.getAttribute('data-index'), 10) - parseInt(b.getAttribute('data-index'), 10);
                });

                sortedCards.forEach(function (card) {
                    grid.appendChild(card);
                });
            }

            if (foundTextEl) {
                foundTextEl.textContent = visibleCount.toLocaleString() + ' ' + (visibleCount === 1 ? 'Product Found' : 'Products Found');
            }

            if (emptyEl) {
                emptyEl.classList.toggle('d-none', visibleCount > 0);
            }
        };

        const syncPriceFromRange = function (changed) {
            if (!rangeMin || !rangeMax || !inputMin || !inputMax) return;
            let minVal = parseInt(rangeMin.value, 10) || 0;
            let maxVal = parseInt(rangeMax.value, 10) || maxPriceLimit;

            if (minVal > maxVal) {
                if (changed === 'min') {
                    minVal = maxVal;
                    rangeMin.value = String(minVal);
                } else {
                    maxVal = minVal;
                    rangeMax.value = String(maxVal);
                }
            }

            inputMin.value = String(minVal);
            inputMax.value = String(maxVal);
            updateRangeFill();
            applyFiltersAndSort();
        };

        const syncPriceFromInputs = function () {
            if (!rangeMin || !rangeMax || !inputMin || !inputMax) return;
            let minVal = Math.max(0, Math.min(maxPriceLimit, parseInt(inputMin.value, 10) || 0));
            let maxVal = Math.max(0, Math.min(maxPriceLimit, parseInt(inputMax.value, 10) || maxPriceLimit));

            if (minVal > maxVal) {
                minVal = maxVal;
            }

            rangeMin.value = String(minVal);
            rangeMax.value = String(maxVal);
            inputMin.value = String(minVal);
            inputMax.value = String(maxVal);
            updateRangeFill();
            applyFiltersAndSort();
        };

        if (rangeMin) rangeMin.addEventListener('input', function () { syncPriceFromRange('min'); });
        if (rangeMax) rangeMax.addEventListener('input', function () { syncPriceFromRange('max'); });
        if (inputMin) inputMin.addEventListener('change', syncPriceFromInputs);
        if (inputMax) inputMax.addEventListener('change', syncPriceFromInputs);

        categoryInputs.concat(discountInputs, brandInputs).forEach(function (checkbox) {
            checkbox.addEventListener('change', applyFiltersAndSort);
        });

        if (sortTrigger && sortDropdown) {
            sortTrigger.addEventListener('click', function (event) {
                event.stopPropagation();
                toggleSortMenu(!sortDropdown.classList.contains('is-open'));
            });

            sortOptions.forEach(function (optBtn) {
                optBtn.addEventListener('click', function () {
                    setSortValue(optBtn.getAttribute('data-tpc-sort-option') || 'featured', true);
                    toggleSortMenu(false);
                });
            });

            document.addEventListener('click', function (event) {
                if (!sortDropdown.contains(event.target)) {
                    toggleSortMenu(false);
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    toggleSortMenu(false);
                }
            });
        }

        // Clear all filters
        page.querySelectorAll('[data-tpc-clear]').forEach(function (clearBtn) {
            clearBtn.addEventListener('click', function () {
                categoryInputs.concat(discountInputs, brandInputs).forEach(function (cb) {
                    cb.checked = false;
                });

                if (rangeMin) rangeMin.value = '0';
                if (rangeMax) rangeMax.value = String(maxPriceLimit);
                if (inputMin) inputMin.value = '0';
                if (inputMax) inputMax.value = String(maxPriceLimit);
                setSortValue('featured', false);

                updateRangeFill();
                applyFiltersAndSort();
            });
        });

        // Accordion collapse/expand
        page.querySelectorAll('[data-tpc-group-toggle]').forEach(function (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                const group = toggleBtn.closest('[data-tpc-group]');
                if (!group) return;
                const isOpen = group.classList.toggle('is-open');
                toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                const icon = toggleBtn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('bi-chevron-up', isOpen);
                    icon.classList.toggle('bi-chevron-down', !isOpen);
                }
            });
        });

        // View More categories toggle
        const viewMoreBtn = page.querySelector('[data-tpc-view-more]');
        if (viewMoreBtn) {
            let expanded = false;
            viewMoreBtn.addEventListener('click', function () {
                expanded = !expanded;
                page.querySelectorAll('.tw-tpc-extra-cat').forEach(function (el) {
                    el.classList.toggle('d-none', !expanded);
                });
                viewMoreBtn.textContent = expanded ? '- View Less' : '+ View More';
            });
        }

        // Grid / List view toggle
        const viewBtns = Array.from(page.querySelectorAll('[data-tpc-view]'));
        viewBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const mode = btn.getAttribute('data-tpc-view');
                viewBtns.forEach(function (item) {
                    const isActive = item === btn;
                    item.classList.toggle('is-active', isActive);
                    item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
                if (grid) {
                    grid.classList.toggle('is-list-view', mode === 'list');
                }
            });
        });

        // Mobile filter drawer
        const sidebar = page.querySelector('[data-tpc-sidebar]');
        const backdrop = page.querySelector('[data-tpc-backdrop]');
        const openFiltersBtn = page.querySelector('[data-tpc-open-filters]');
        const closeFiltersBtn = page.querySelector('[data-tpc-close-filters]');

        const toggleDrawer = function (open) {
            if (sidebar) sidebar.classList.toggle('is-open', open);
            if (backdrop) backdrop.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        };

        if (openFiltersBtn) openFiltersBtn.addEventListener('click', function () { toggleDrawer(true); });
        if (closeFiltersBtn) closeFiltersBtn.addEventListener('click', function () { toggleDrawer(false); });
        if (backdrop) backdrop.addEventListener('click', function () { toggleDrawer(false); });

        // Wishlist toggle
        page.querySelectorAll('[data-tpc-wishlist]').forEach(function (btn) {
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

        // Add to Cart feedback
        page.querySelectorAll('[data-tpc-add-cart]').forEach(function (btn) {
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

        // Card color swatch switching
        page.querySelectorAll('[data-card-color-swatch]').forEach(function (swatchBtn) {
            swatchBtn.addEventListener('click', function () {
                const card = swatchBtn.closest('[data-product-card]');
                if (!card) return;

                card.querySelectorAll('[data-card-color-swatch]').forEach(function (item) {
                    const isActive = item === swatchBtn;
                    item.classList.toggle('is-active', isActive);
                    item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });

                const colorNameEl = card.querySelector('[data-card-color-name]');
                const colorName = swatchBtn.getAttribute('data-color-name') || '';
                if (colorNameEl && colorName) {
                    colorNameEl.textContent = colorName;
                }

                const colorImg = swatchBtn.getAttribute('data-color-image') || '';
                const cardImg = card.querySelector('[data-card-img]');
                if (cardImg) {
                    const nextSrc = colorImg || cardImg.getAttribute('data-default-src') || '';
                    if (nextSrc) {
                        cardImg.src = nextSrc;
                    }
                }

                const colorUrl = swatchBtn.getAttribute('data-color-url') || '';
                if (colorUrl) {
                    card.querySelectorAll('[data-card-link]').forEach(function (link) {
                        link.setAttribute('href', colorUrl);
                    });
                }
            });
        });

        updateRangeFill();
    });
</script>
@endsection
