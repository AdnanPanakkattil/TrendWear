document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('[data-pd-page]');
    if (!page) return;

    /* 1. Gallery Switching */
    const mainImg = page.querySelector('[data-pd-main-img]');
    const thumbs = Array.from(page.querySelectorAll('[data-pd-thumb]'));
    const dots = Array.from(page.querySelectorAll('[data-pd-dot]'));
    const prevBtn = page.querySelector('[data-pd-prev]');
    const nextBtn = page.querySelector('[data-pd-next]');
    const rotateBtn = page.querySelector('[data-pd-rotate-btn]');
    let activeIndex = 0;

    const showImageAt = function (index) {
        if (!thumbs.length) return;
        activeIndex = (index + thumbs.length) % thumbs.length;
        const src = thumbs[activeIndex].getAttribute('data-pd-src');
        if (src && mainImg) {
            mainImg.src = src;
        }

        thumbs.forEach(function (thumb, i) {
            thumb.classList.toggle('is-active', i === activeIndex);
        });

        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === activeIndex);
        });
    };

    thumbs.forEach(function (thumb, i) {
        thumb.addEventListener('click', function () {
            showImageAt(i);
        });
    });

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            showImageAt(i);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            showImageAt(activeIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            showImageAt(activeIndex + 1);
        });
    }

    if (rotateBtn) {
        rotateBtn.addEventListener('click', function () {
            showImageAt(activeIndex + 1);
        });
    }

    /* 2. Color & Size Selection (UI Only) */
    const colorBtns = Array.from(page.querySelectorAll('[data-pd-color]'));
    const sizeBtns = Array.from(page.querySelectorAll('[data-pd-size]'));
    const colorLabel = page.querySelector('[data-pd-color-label]');
    const sizeLabel = page.querySelector('[data-pd-size-label]');

    colorBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            colorBtns.forEach(function (item) {
                item.classList.remove('is-active');
            });
            btn.classList.add('is-active');
            if (colorLabel) {
                colorLabel.textContent = btn.getAttribute('data-color-name') || 'Classic Default';
            }
        });
    });

    sizeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            sizeBtns.forEach(function (item) {
                item.classList.remove('is-active');
            });
            btn.classList.add('is-active');
            if (sizeLabel) {
                sizeLabel.textContent = btn.getAttribute('data-size-label') || btn.textContent.trim();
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

    /* Expandable Offer Box & Sidebar View All Offers */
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
            if (!lightbox) return;
            if (lightboxImg && mainImg) {
                lightboxImg.src = mainImg.src;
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
