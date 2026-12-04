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
</div>

@endsection
