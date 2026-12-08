document.addEventListener('DOMContentLoaded', function () {
    /* Horizontal Product Carousels (Suggested for You & Trending Products) */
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
    });

    /* Deals of the Week Carousel & Live Countdown */
    const dowSection = document.querySelector('[data-dow-section]');
    if (dowSection) {
        const dowTrack = dowSection.querySelector('[data-dow-track]');
        const dowGrid = dowSection.querySelector('[data-dow-grid]');
        const dowPrev = dowSection.querySelector('[data-dow-prev]');
        const dowNext = dowSection.querySelector('[data-dow-next]');

        const updateDowNav = function () {
            if (!dowTrack || !dowPrev || !dowNext) return;
            const maxScroll = Math.max(0, dowTrack.scrollWidth - dowTrack.clientWidth);
            const hasOverflow = maxScroll > 4;

            dowPrev.disabled = !hasOverflow || dowTrack.scrollLeft <= 4;
            dowNext.disabled = !hasOverflow || dowTrack.scrollLeft >= maxScroll - 4;
        };

        const scrollDowCard = function (direction) {
            if (!dowTrack || !dowGrid) return;
            const firstCard = dowTrack.querySelector('[data-dow-card]');
            const gap = parseFloat(window.getComputedStyle(dowGrid).columnGap || '10');
            const step = firstCard ? firstCard.getBoundingClientRect().width + gap : dowTrack.clientWidth * 0.75;

            dowTrack.scrollBy({
                left: direction * step,
                behavior: 'smooth',
            });
        };

        if (dowPrev) {
            dowPrev.addEventListener('click', function () {
                scrollDowCard(-1);
            });
        }

        if (dowNext) {
            dowNext.addEventListener('click', function () {
                scrollDowCard(1);
            });
        }

        if (dowTrack) {
            dowTrack.addEventListener('scroll', updateDowNav, { passive: true });
        }

        window.addEventListener('resize', updateDowNav, { passive: true });
        updateDowNav();

        const daysEl = dowSection.querySelector('[data-dow-days]');
        const hrsEl = dowSection.querySelector('[data-dow-hrs]');
        const minsEl = dowSection.querySelector('[data-dow-mins]');
        const secsEl = dowSection.querySelector('[data-dow-secs]');

        if (daysEl && hrsEl && minsEl && secsEl) {
            let remainingSeconds = (2 * 86400) + (14 * 3600) + (36 * 60) + 20;

            const renderCountdown = function () {
                const d = Math.floor(remainingSeconds / 86400);
                const h = Math.floor((remainingSeconds % 86400) / 3600);
                const m = Math.floor((remainingSeconds % 3600) / 60);
                const s = remainingSeconds % 60;

                daysEl.textContent = String(d).padStart(2, '0');
                hrsEl.textContent = String(h).padStart(2, '0');
                minsEl.textContent = String(m).padStart(2, '0');
                secsEl.textContent = String(s).padStart(2, '0');
            };

            renderCountdown();
            window.setInterval(function () {
                if (remainingSeconds > 0) {
                    remainingSeconds -= 1;
                    renderCountdown();
                }
            }, 1000);
        }
    }

    /* Product Card Color Swatch Switching */
    document.querySelectorAll('[data-card-color-swatch]').forEach(function (swatchBtn) {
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

    /* Shared Wishlist & Add to Cart Interactions */
    document.querySelectorAll('[data-tp-wishlist]').forEach(function (btn) {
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

    document.querySelectorAll('[data-tp-add-cart]').forEach(function (btn) {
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
