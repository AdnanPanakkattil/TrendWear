document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('[data-pd-page]');
    if (!page) return;

    /* 0. Read Backend Product Configuration */
    let config = {
        productName: '',
        colors: [],
        sizes: [],
        variants: [],
        fallbackImages: [],
        defaultPricing: null,
        selectedColorId: null,
        selectedSizeId: null,
    };

    const configEl = page.querySelector('[data-pd-config]');
    if (configEl && configEl.textContent) {
        try {
            config = Object.assign(config, JSON.parse(configEl.textContent));
        } catch (err) {
            // Keep default config if JSON cannot be parsed.
        }
    }

    const state = {
        colorId: config.selectedColorId !== null && config.selectedColorId !== undefined ? Number(config.selectedColorId) : null,
        sizeId: config.selectedSizeId !== null && config.selectedSizeId !== undefined ? Number(config.selectedSizeId) : null,
        activeIndex: 0,
        images: [],
    };

    /* 1. Dynamic Color-Based Gallery Switching */
    const mainImg = page.querySelector('[data-pd-main-img]');
    const mainPlaceholder = page.querySelector('[data-pd-main-placeholder]');
    const thumbsContainer = page.querySelector('[data-pd-thumbs]');
    const dotsContainer = page.querySelector('[data-pd-dots]');
    const prevBtn = page.querySelector('[data-pd-prev]');
    const nextBtn = page.querySelector('[data-pd-next]');
    const rotateBtn = page.querySelector('[data-pd-rotate-btn]');
    const zoomBtns = Array.from(page.querySelectorAll('[data-pd-zoom-open]'));
    const descImg = page.querySelector('[data-pd-desc-img]');
    const descPlaceholder = page.querySelector('[data-pd-desc-placeholder]');
    const lightboxImgEl = page.querySelector('[data-pd-lightbox-img]');

    const getColorById = function (colorId) {
        if (colorId === null || colorId === undefined) return null;
        return (config.colors || []).find(function (c) {
            return Number(c.id) === Number(colorId);
        }) || null;
    };

    const resolveImagesForColor = function (colorId) {
        const color = getColorById(colorId);
        if (color && Array.isArray(color.images) && color.images.length > 0) {
            return color.images.slice();
        }
        return Array.isArray(config.fallbackImages) ? config.fallbackImages.slice() : [];
    };

    const updateSecondaryPreviews = function (primaryUrl) {
        if (descImg && descPlaceholder) {
            if (primaryUrl) {
                descImg.src = primaryUrl;
                descImg.classList.remove('d-none');
                descPlaceholder.classList.add('d-none');
            } else {
                descImg.removeAttribute('src');
                descImg.classList.add('d-none');
                descPlaceholder.classList.remove('d-none');
            }
        }

        if (lightboxImgEl) {
            if (primaryUrl) {
                lightboxImgEl.src = primaryUrl;
                lightboxImgEl.classList.remove('d-none');
            } else {
                lightboxImgEl.removeAttribute('src');
                lightboxImgEl.classList.add('d-none');
            }
        }
    };

    const showImageAt = function (index) {
        if (!state.images.length) return;
        state.activeIndex = (index + state.images.length) % state.images.length;
        const activeSrc = state.images[state.activeIndex];

        if (mainImg && activeSrc) {
            mainImg.src = activeSrc;
            mainImg.classList.remove('d-none');
        }
        if (mainPlaceholder) {
            mainPlaceholder.classList.add('d-none');
        }

        if (thumbsContainer) {
            thumbsContainer.querySelectorAll('[data-pd-thumb]').forEach(function (thumb, i) {
                thumb.classList.toggle('is-active', i === state.activeIndex);
            });
        }

        if (dotsContainer) {
            dotsContainer.querySelectorAll('[data-pd-dot]').forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === state.activeIndex);
            });
        }
    };

    const renderGallery = function (images) {
        state.images = Array.isArray(images) ? images.filter(Boolean) : [];
        state.activeIndex = 0;

        const hasImages = state.images.length > 0;
        const hasMultiple = state.images.length > 1;
        const altBase = config.productName || 'Product';

        if (thumbsContainer) {
            thumbsContainer.textContent = '';

            if (hasImages) {
                state.images.forEach(function (src, idx) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'tw-pd-thumb' + (idx === 0 ? ' is-active' : '');
                    btn.setAttribute('data-pd-thumb', '');
                    btn.setAttribute('data-pd-index', String(idx));
                    btn.setAttribute('data-pd-src', src);
                    btn.setAttribute('aria-label', 'View image ' + (idx + 1));

                    const img = document.createElement('img');
                    img.src = src;
                    img.alt = altBase + ' view ' + (idx + 1);
                    img.loading = 'lazy';
                    btn.appendChild(img);

                    btn.addEventListener('click', function () {
                        showImageAt(idx);
                    });

                    thumbsContainer.appendChild(btn);
                });
            } else {
                const placeholder = document.createElement('div');
                placeholder.className = 'tw-pd-thumb is-active tw-pd-thumb--placeholder';
                placeholder.setAttribute('data-pd-thumb-placeholder', '');
                const icon = document.createElement('i');
                icon.className = 'bi bi-bag';
                icon.setAttribute('aria-hidden', 'true');
                placeholder.appendChild(icon);
                thumbsContainer.appendChild(placeholder);
            }
        }

        if (dotsContainer) {
            dotsContainer.textContent = '';
            dotsContainer.classList.toggle('d-none', !hasMultiple);

            if (hasMultiple) {
                state.images.forEach(function (_, idx) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'tw-pd-dot' + (idx === 0 ? ' is-active' : '');
                    dot.setAttribute('data-pd-dot', '');
                    dot.setAttribute('data-pd-index', String(idx));
                    dot.setAttribute('aria-label', 'Go to image ' + (idx + 1));
                    dot.addEventListener('click', function () {
                        showImageAt(idx);
                    });
                    dotsContainer.appendChild(dot);
                });
            }
        }

        if (prevBtn) prevBtn.classList.toggle('d-none', !hasMultiple);
        if (nextBtn) nextBtn.classList.toggle('d-none', !hasMultiple);
        if (rotateBtn) rotateBtn.classList.toggle('d-none', !hasMultiple);
        zoomBtns.forEach(function (btn) {
            btn.classList.toggle('d-none', !hasImages);
        });

        if (hasImages) {
            showImageAt(0);
            updateSecondaryPreviews(state.images[0]);
        } else {
            if (mainImg) {
                mainImg.removeAttribute('src');
                mainImg.classList.add('d-none');
            }
            if (mainPlaceholder) {
                mainPlaceholder.classList.remove('d-none');
            }
            updateSecondaryPreviews('');
        }
    };

    // Bind initial server-rendered thumbnails & dots immediately
    state.images = Array.from(page.querySelectorAll('[data-pd-thumb]'))
        .map(function (el) { return el.getAttribute('data-pd-src'); })
        .filter(Boolean);

    page.querySelectorAll('[data-pd-thumb]').forEach(function (thumb, i) {
        thumb.addEventListener('click', function () {
            showImageAt(i);
        });
    });

    page.querySelectorAll('[data-pd-dot]').forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            showImageAt(i);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            showImageAt(state.activeIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            showImageAt(state.activeIndex + 1);
        });
    }

    if (rotateBtn) {
        rotateBtn.addEventListener('click', function () {
            showImageAt(state.activeIndex + 1);
        });
    }

    /* 2. Backend Color, Size & Variant Pricing Synchronization */
    const colorBtns = Array.from(page.querySelectorAll('[data-pd-color]'));
    const sizeBtns = Array.from(page.querySelectorAll('[data-pd-size]'));
    const colorLabel = page.querySelector('[data-pd-color-label]');
    const titleColorEl = page.querySelector('[data-pd-title-color]');
    const sizeLabel = page.querySelector('[data-pd-size-label]');
    const priceEl = page.querySelector('[data-pd-price]');
    const comparePriceEl = page.querySelector('[data-pd-compare-price]');
    const offPillEl = page.querySelector('[data-pd-off-pill]');
    const stageBadgeEl = page.querySelector('[data-pd-stage-badge]');

    const applyPricing = function (pricing) {
        if (!pricing) return;

        if (priceEl && pricing.formatted_display_price) {
            priceEl.textContent = pricing.formatted_display_price;
        }

        if (comparePriceEl) {
            if (pricing.formatted_compare_price) {
                comparePriceEl.textContent = pricing.formatted_compare_price;
                comparePriceEl.classList.remove('d-none');
            } else {
                comparePriceEl.textContent = '';
                comparePriceEl.classList.add('d-none');
            }
        }

        if (offPillEl) {
            if (pricing.discount_percent) {
                offPillEl.textContent = pricing.discount_percent + '% OFF';
                offPillEl.classList.remove('d-none');
            } else {
                offPillEl.textContent = '';
                offPillEl.classList.add('d-none');
            }
        }

        if (stageBadgeEl) {
            if (pricing.discount_percent) {
                stageBadgeEl.textContent = '-' + pricing.discount_percent + '%';
                stageBadgeEl.classList.remove('d-none');
            } else {
                stageBadgeEl.textContent = '';
                stageBadgeEl.classList.add('d-none');
            }
        }
    };

    const findMatchingVariant = function (colorId, sizeId) {
        const variants = Array.isArray(config.variants) ? config.variants : [];
        if (!variants.length) return null;

        let match = null;
        if (colorId !== null && sizeId !== null) {
            match = variants.find(function (v) {
                return Number(v.color_id) === Number(colorId) && Number(v.size_id) === Number(sizeId);
            }) || null;
        }
        if (!match && colorId !== null) {
            match = variants.find(function (v) {
                return Number(v.color_id) === Number(colorId) && v.size_id === null;
            }) || null;
        }
        if (!match && sizeId !== null) {
            match = variants.find(function (v) {
                return v.color_id === null && Number(v.size_id) === Number(sizeId);
            }) || null;
        }

        return match;
    };

    const syncVariantPricing = function () {
        const matched = findMatchingVariant(state.colorId, state.sizeId);
        applyPricing(matched || config.defaultPricing);
    };

    const selectSizeButton = function (targetBtn) {
        if (!targetBtn || targetBtn.disabled) return;
        sizeBtns.forEach(function (item) {
            const isActive = item === targetBtn;
            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
        const sizeIdAttr = targetBtn.getAttribute('data-size-id');
        state.sizeId = sizeIdAttr ? Number(sizeIdAttr) : null;
        if (sizeLabel) {
            sizeLabel.textContent = targetBtn.getAttribute('data-size-label') || targetBtn.textContent.trim();
        }
        syncVariantPricing();
    };

    const syncSizesForColor = function (colorId) {
        if (!sizeBtns.length) return;
        const variants = Array.isArray(config.variants) ? config.variants : [];
        const colorSizeIds = colorId !== null
            ? variants
                .filter(function (v) { return Number(v.color_id) === Number(colorId) && v.size_id !== null; })
                .map(function (v) { return Number(v.size_id); })
            : [];

        const restrictSizes = colorSizeIds.length > 0;
        let activeBtnStillValid = false;
        let firstAvailableBtn = null;

        sizeBtns.forEach(function (btn) {
            const btnSizeId = Number(btn.getAttribute('data-size-id'));
            const isAvailable = !restrictSizes || colorSizeIds.includes(btnSizeId);

            btn.disabled = !isAvailable;
            btn.classList.toggle('is-unavailable', !isAvailable);

            if (isAvailable && !firstAvailableBtn) {
                firstAvailableBtn = btn;
            }
            if (isAvailable && state.sizeId !== null && btnSizeId === state.sizeId) {
                activeBtnStillValid = true;
            }
        });

        if (!activeBtnStillValid && firstAvailableBtn) {
            selectSizeButton(firstAvailableBtn);
        } else {
            syncVariantPricing();
        }
    };

    colorBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            colorBtns.forEach(function (item) {
                const isActive = item === btn;
                item.classList.toggle('is-active', isActive);
                item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            const colorIdAttr = btn.getAttribute('data-color-id');
            state.colorId = colorIdAttr ? Number(colorIdAttr) : null;

            const colorName = btn.getAttribute('data-color-name') || '';
            if (colorLabel) {
                colorLabel.textContent = colorName;
            }
            if (titleColorEl) {
                titleColorEl.textContent = colorName ? ' (' + colorName + ')' : '';
            }
            page.querySelectorAll('[data-pd-highlight-color]').forEach(function (el) {
                el.textContent = colorName;
            });

            renderGallery(resolveImagesForColor(state.colorId));
            syncSizesForColor(state.colorId);

            if (state.colorId !== null && window.history && window.history.replaceState) {
                try {
                    const url = new URL(window.location.href);
                    url.searchParams.set('color', String(state.colorId));
                    window.history.replaceState({}, '', url.toString());
                } catch (err) {
                    // Ignore URL update failures in restricted environments.
                }
            }
        });
    });

    sizeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            selectSizeButton(btn);
        });
    });

    /* Related Product Card Color Swatch Switching */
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

    /* 3. Quantity Stepper (UI Only) */
    const qtyInput = page.querySelector('[data-pd-qty-input]');
    const qtyDec = page.querySelector('[data-pd-qty-dec]');
    const qtyInc = page.querySelector('[data-pd-qty-inc]');

    const getQuantity = function () {
        return Math.max(1, parseInt(qtyInput?.value || '1', 10) || 1);
    };

    if (qtyDec && qtyInput) {
        qtyDec.addEventListener('click', function () {
            qtyInput.value = String(Math.max(1, getQuantity() - 1));
        });
    }

    if (qtyInc && qtyInput) {
        qtyInc.addEventListener('click', function () {
            qtyInput.value = String(Math.min(10, getQuantity() + 1));
        });
    }

    /* 4. Add to Cart, Buy Now, Wishlist, Share & Copy Promo Code */
    const incrementCartBadge = function (amount) {
        const cartBadge = document.querySelector('.tw-cart-badge');
        if (!cartBadge) return;
        const currentCount = parseInt(cartBadge.textContent || '0', 10) || 0;
        cartBadge.textContent = String(currentCount + amount);
    };

    const addCartBtn = page.querySelector('[data-pd-add-cart]');
    if (addCartBtn) {
        addCartBtn.addEventListener('click', function () {
            incrementCartBadge(getQuantity());
            const label = addCartBtn.querySelector('span');
            const icon = addCartBtn.querySelector('i');

            addCartBtn.classList.add('is-added');
            if (label) label.textContent = 'Added to Cart';
            if (icon) {
                icon.classList.remove('bi-cart3');
                icon.classList.add('bi-check2');
            }

            window.setTimeout(function () {
                addCartBtn.classList.remove('is-added');
                if (label) label.textContent = 'Add to Cart';
                if (icon) {
                    icon.classList.remove('bi-check2');
                    icon.classList.add('bi-cart3');
                }
            }, 1400);
        });
    }

    const buyNowBtn = page.querySelector('[data-pd-buy-now]');
    if (buyNowBtn) {
        buyNowBtn.addEventListener('click', function () {
            incrementCartBadge(getQuantity());
            const label = buyNowBtn.querySelector('span');
            if (label) {
                label.textContent = 'Added for Checkout';
                window.setTimeout(function () {
                    label.textContent = 'Buy Now';
                }, 1400);
            }
        });
    }

    const toggleWishlistIcon = function (btn) {
        const isActive = btn.classList.toggle('is-active');
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        const icon = btn.querySelector('i');
        if (icon) {
            icon.classList.toggle('bi-heart', !isActive);
            icon.classList.toggle('bi-heart-fill', isActive);
        }
    };

    page.querySelectorAll('[data-pd-wishlist], [data-pd-card-wishlist]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            toggleWishlistIcon(btn);
        });
    });

    const shareBtn = page.querySelector('[data-pd-share]');
    if (shareBtn) {
        shareBtn.addEventListener('click', function () {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).catch(function () {});
            }
            const icon = shareBtn.querySelector('i');
            if (icon) {
                icon.classList.remove('bi-share');
                icon.classList.add('bi-check2');
                window.setTimeout(function () {
                    icon.classList.remove('bi-check2');
                    icon.classList.add('bi-share');
                }, 1200);
            }
        });
    }

    const copyBtn = page.querySelector('[data-pd-copy-code]');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const code = copyBtn.getAttribute('data-pd-copy-code') || 'PREPAID10';
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).catch(function () {});
            }
            const label = copyBtn.querySelector('[data-pd-copy-label]');
            if (label) {
                label.textContent = 'Copied!';
                window.setTimeout(function () {
                    label.textContent = 'Copy';
                }, 1400);
            }
        });
    }

    /* Expandable Offer Box, Sidebar Collapsible Panels & Address Editor */
    page.querySelectorAll('[data-pd-collapse-toggle]').forEach(function (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const card = toggleBtn.closest('[data-pd-collapse-card]');
            const body = card ? card.querySelector('[data-pd-collapse-body]') : null;
            if (!body) return;

            const isHidden = body.classList.toggle('d-none');
            toggleBtn.classList.toggle('is-collapsed', isHidden);
            toggleBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    });

    const addressToggle = page.querySelector('[data-pd-address-toggle]');
    const addressEditor = page.querySelector('[data-pd-address-editor]');
    const addressInput = page.querySelector('[data-pd-address-input]');
    const addressSave = page.querySelector('[data-pd-address-save]');
    const addressText = page.querySelector('[data-pd-address-text]');

    if (addressToggle && addressEditor) {
        addressToggle.addEventListener('click', function () {
            const isOpen = !addressEditor.classList.toggle('d-none');
            addressToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen && addressInput) {
                addressInput.focus();
            }
        });
    }

    if (addressSave && addressInput && addressText && addressEditor) {
        const applyAddress = function () {
            const nextAddress = addressInput.value.trim();
            if (nextAddress) {
                addressText.textContent = nextAddress;
            }
            addressEditor.classList.add('d-none');
            if (addressToggle) {
                addressToggle.setAttribute('aria-expanded', 'false');
            }
        };

        addressSave.addEventListener('click', applyAddress);
        addressInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyAddress();
            }
        });
    }

    const offerToggle = page.querySelector('[data-pd-offer-toggle]');
    const offerExtra = page.querySelector('[data-pd-offer-extra]');
    if (offerToggle && offerExtra) {
        offerToggle.addEventListener('click', function () {
            const isOpen = !offerExtra.classList.toggle('d-none');
            offerToggle.classList.toggle('is-open', isOpen);
            offerToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    const moreOffersBtn = page.querySelector('[data-pd-toggle-offers]');
    const extraOffers = Array.from(page.querySelectorAll('[data-pd-more-offer]'));
    if (moreOffersBtn && extraOffers.length) {
        moreOffersBtn.addEventListener('click', function () {
            const isExpanded = moreOffersBtn.classList.toggle('is-expanded');
            extraOffers.forEach(function (item) {
                item.classList.toggle('d-none', !isExpanded);
            });
            const label = moreOffersBtn.querySelector('[data-pd-offers-label]');
            if (label) {
                label.textContent = isExpanded ? 'Show Less' : 'View All Offers';
            }
        });
    }

    /* Fullscreen Image Zoom Lightbox */
    const lightbox = page.querySelector('[data-pd-lightbox]');
    const lightboxImg = page.querySelector('[data-pd-lightbox-img]');
    const zoomClose = page.querySelector('[data-pd-zoom-close]');

    const closeLightbox = function () {
        if (!lightbox) return;
        lightbox.classList.add('d-none');
        document.body.style.overflow = '';
    };

    page.querySelectorAll('[data-pd-zoom-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!lightbox || !state.images.length) return;
            if (lightboxImg && mainImg && mainImg.src) {
                lightboxImg.src = mainImg.src;
                lightboxImg.classList.remove('d-none');
            }
            lightbox.classList.remove('d-none');
            document.body.style.overflow = 'hidden';
        });
    });

    if (zoomClose) {
        zoomClose.addEventListener('click', closeLightbox);
    }

    if (lightbox) {
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !lightbox.classList.contains('d-none')) {
                closeLightbox();
            }
        });
    }

    /* 5. Description / Specs / Reviews / Size Guide / Shipping Tabs */
    const tabBtns = Array.from(page.querySelectorAll('[data-pd-tab]'));
    const tabPanels = Array.from(page.querySelectorAll('[data-pd-panel]'));

    const activateTab = function (tabName) {
        tabBtns.forEach(function (btn) {
            const isMatch = btn.getAttribute('data-pd-tab') === tabName;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });

        tabPanels.forEach(function (panel) {
            panel.classList.toggle('is-active', panel.getAttribute('data-pd-panel') === tabName);
        });
    };

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activateTab(btn.getAttribute('data-pd-tab') || 'description');
        });
    });

    page.querySelectorAll('[data-pd-jump-tab]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const targetTab = trigger.getAttribute('data-pd-jump-tab') || 'description';
            activateTab(targetTab);
            const tabsSection = document.getElementById('product-details-tabs');
            if (tabsSection) {
                tabsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /* 6. Inline Write a Review Form */
    const toggleReviewBtn = page.querySelector('[data-pd-toggle-review-form]');
    const reviewForm = page.querySelector('[data-pd-review-form]');
    const starPicks = Array.from(page.querySelectorAll('[data-pd-star-pick]'));

    if (toggleReviewBtn && reviewForm) {
        toggleReviewBtn.addEventListener('click', function () {
            reviewForm.classList.toggle('d-none');
        });

        reviewForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const textarea = reviewForm.querySelector('textarea');
            if (textarea) textarea.value = '';
            reviewForm.classList.add('d-none');
            const label = toggleReviewBtn.querySelector('span');
            if (label) {
                label.textContent = 'Review Submitted!';
                window.setTimeout(function () {
                    label.textContent = 'Write a Review';
                }, 1800);
            }
        });
    }

    starPicks.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const value = parseInt(btn.getAttribute('data-pd-star-pick') || '5', 10);
            starPicks.forEach(function (star) {
                const starVal = parseInt(star.getAttribute('data-pd-star-pick') || '0', 10);
                star.classList.toggle('is-active', starVal <= value);
            });
        });
    });

    /* 7. You May Also Like Carousel + Card Add to Cart */
    const relatedSection = page.querySelector('[data-pd-related]');
    if (relatedSection) {
        const relTrack = relatedSection.querySelector('[data-pd-rel-track]');
        const relGrid = relatedSection.querySelector('[data-pd-rel-grid]');
        const relPrev = relatedSection.querySelector('[data-pd-rel-prev]');
        const relNext = relatedSection.querySelector('[data-pd-rel-next]');

        const updateRelNav = function () {
            if (!relTrack || !relPrev || !relNext) return;
            const maxScroll = Math.max(0, relTrack.scrollWidth - relTrack.clientWidth);
            const hasOverflow = maxScroll > 4;

            relPrev.disabled = !hasOverflow || relTrack.scrollLeft <= 4;
            relNext.disabled = !hasOverflow || relTrack.scrollLeft >= maxScroll - 4;
        };

        const scrollRelated = function (direction) {
            if (!relTrack || !relGrid) return;
            const firstCard = relTrack.querySelector('[data-pd-rel-card]');
            const gap = parseFloat(window.getComputedStyle(relGrid).columnGap || '14');
            const step = firstCard ? firstCard.getBoundingClientRect().width + gap : relTrack.clientWidth * 0.75;

            relTrack.scrollBy({
                left: direction * step,
                behavior: 'smooth',
            });
        };

        if (relPrev) {
            relPrev.addEventListener('click', function () {
                scrollRelated(-1);
            });
        }

        if (relNext) {
            relNext.addEventListener('click', function () {
                scrollRelated(1);
            });
        }

        if (relTrack) {
            relTrack.addEventListener('scroll', updateRelNav, { passive: true });
        }

        window.addEventListener('resize', updateRelNav, { passive: true });
        updateRelNav();
    }

    page.querySelectorAll('[data-pd-card-cart]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            incrementCartBadge(1);
            const label = btn.querySelector('span');
            const icon = btn.querySelector('i');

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
