/* =====================================================
   CUSTOMER ACCOUNT DROPDOWN
===================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const track = document.getElementById("newArrivalsTrack");
    if (!track) return;

    const controls = track.parentElement.querySelectorAll("[data-arrivals-direction]");
    const updateControls = () => {
        const overflows = track.scrollWidth > track.clientWidth + 1;
        controls.forEach(button => {

            button.disabled = Number(button.dataset.arrivalsDirection) < 0
                ? track.scrollLeft <= 1
                : track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
            button.hidden = !overflows || button.disabled;
        });
    };

    controls.forEach(button => button.addEventListener("click", () => {
        const card = track.querySelector(".product-card");
        if (!card) return;
        const step = card.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap);
        track.scrollBy({
            left: Number(button.dataset.arrivalsDirection) * step,
            behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth"
        });
    }));
    track.addEventListener("scroll", updateControls, { passive: true });
    if (typeof ResizeObserver !== "undefined") {
        new ResizeObserver(updateControls).observe(track);
    } else {
        window.addEventListener("resize", updateControls);
    }
    updateControls();
});

const accountDropdown =
    document.querySelector('.account-dropdown');

const accountDropdownTrigger =
    document.getElementById('accountDropdownTrigger');

const accountDropdownMenu =
    document.getElementById('accountDropdownMenu');


function closeAccountDropdown() {

    if (!accountDropdown) {
        return;
    }

    accountDropdown.classList.remove('active');

    if (accountDropdownTrigger) {
        accountDropdownTrigger.setAttribute(
            'aria-expanded',
            'false'
        );
    }

    if (accountDropdownMenu) {
        accountDropdownMenu.setAttribute(
            'aria-hidden',
            'true'
        );
    }
}


if (
    accountDropdown &&
    accountDropdownTrigger &&
    accountDropdownMenu
) {

    /* CLICK AVATAR / NAME */

    accountDropdownTrigger.addEventListener(
        'click',
        function (event) {

            event.preventDefault();
            event.stopPropagation();

            const isOpen =
                accountDropdown.classList.contains('active');

            if (isOpen) {

                closeAccountDropdown();

            } else {

                accountDropdown.classList.add('active');

                accountDropdownTrigger.setAttribute(
                    'aria-expanded',
                    'true'
                );

                accountDropdownMenu.setAttribute(
                    'aria-hidden',
                    'false'
                );

            }

        }
    );


    /* PREVENT MENU CLICK FROM CLOSING BEFORE LINK WORKS */

    accountDropdownMenu.addEventListener(
        'click',
        function (event) {

            event.stopPropagation();

        }
    );


    /* CLICK OUTSIDE */

    document.addEventListener(
        'click',
        function () {

            closeAccountDropdown();

        }
    );

}

document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.size-option').forEach(function (button) {
                button.addEventListener('click', function () {
                    const row = button.closest('.product-size-row');
                    if (!row) return;

                    row.querySelectorAll('.size-option').forEach(function (option) {
                        option.classList.remove('selected');
                        option.setAttribute('aria-pressed', 'false');
                    });

                    button.classList.add('selected');
                    button.setAttribute('aria-pressed', 'true');
                });
            });
        });


document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".pv-home-cart-form").forEach(form => {
        const sizeButtons = form.querySelectorAll(
            ".size-option[data-variant-id]"
        );

        const variantInput = form.querySelector(
            ".pv-home-variant-input"
        );

        const priceDisplay = form.querySelector(".product-price");
        const addButton = form.querySelector(".add-to-bag-btn");

        sizeButtons.forEach(button => {
            button.addEventListener("click", () => {
                if (button.disabled) return;

                sizeButtons.forEach(option => {
                    option.classList.remove("selected");
                    option.setAttribute("aria-pressed", "false");
                });

                button.classList.add("selected");
                button.setAttribute("aria-pressed", "true");

                variantInput.value = button.dataset.variantId;

                const price = Number(button.dataset.price);
                const stock = Number(button.dataset.stock);

                priceDisplay.textContent =
                    "₱" + price.toLocaleString("en-PH", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                addButton.disabled = stock <= 0;

                const label = addButton.querySelector(
                    ".pv-home-add-label"
                );

                if (label) {
                    label.textContent = stock > 0
                        ? "Add to Bag"
                        : "Out of Stock";
                }
            });
        });
    });
});

/* Storefront scroll reveals: progressive enhancement; content stays visible without JS. */
(() => {
    function initScrollReveals() {
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (motion.matches || !('IntersectionObserver' in window) ||
            typeof Element.prototype.animate !== 'function') return;

        const homeTargets = [
            '.pv-trust-item',
            '.new-arrivals-heading',
            '.bestsellers-intro',
            '.bestsellers .product-card',
            '.pv-story-collage',
            '.pv-story-content',
            '.pv-skin-quiz-banner',
            '.pv-reviews-heading',
            '.pv-home-reviews-viewport'
        ].join(', ');
        const targets = document.querySelectorAll([
            homeTargets,
            '.shop-page .shop-heading',
            '.shop-page .shop-product-card',
            '.pd-page .pd-reviews-heading',
            '.pd-page .pd-review-card'
        ].join(', '));
        if (!targets.length) return;

        const running = new Map();
        const observer = new IntersectionObserver(entries => {
            let stagger = 0;
            entries.forEach(entry => {
                const target = entry.target;
                const isShopProduct = target.matches('.shop-page .shop-product-card');
                const repeats = isShopProduct || target.matches(homeTargets);
                if (!entry.isIntersecting && !repeats) return;
                if (!repeats) observer.unobserve(target);
                const previous = running.get(target);
                if (previous) previous.cancel();
                if (motion.matches || target.contains(document.activeElement)) return;

                if (!entry.isIntersecting) {
                    // Keep homepage sections and product cards observed for repeat scroll reveals.
                    // Opacity alone keeps the observer's geometry stable at viewport edges.
                    const fadeOut = target.animate([{ opacity: 0 }], {
                        duration: 320, easing: 'ease-out', fill: 'forwards'
                    });
                    running.set(target, fadeOut);
                    fadeOut.oncancel = () => {
                        if (running.get(target) === fadeOut) running.delete(target);
                    };
                    return;
                }
                const animation = target.animate([
                    { opacity: 0, transform: repeats ? 'none' : 'translateY(24px)' },
                    { opacity: 1, transform: repeats ? 'none' : 'translateY(0)' }
                ], {
                    duration: repeats ? 900 : 600,
                    delay: repeats ? 0 : Math.min(stagger++ * 70, 210),
                    easing: repeats ? 'cubic-bezier(0.25, 0.1, 0.25, 1)' : 'cubic-bezier(0.22, 1, 0.36, 1)',
                    fill: 'backwards'
                });
                running.set(target, animation);
                animation.onfinish = animation.oncancel = () => { if (running.get(target) === animation) running.delete(target); };
            });
        }, { threshold: 0, rootMargin: '0px 0px -32px 0px' });

        targets.forEach(target => observer.observe(target));
        // Keyboard navigation must reveal focused controls immediately.
        document.addEventListener('focusin', event => {
            running.forEach((animation, target) => {
                if (target.contains(event.target)) animation.cancel();
            });
        });
        motion.addEventListener('change', () => {
            if (!motion.matches) return;
            observer.disconnect();
            running.forEach(animation => animation.cancel());
            running.clear();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollReveals, { once: true });
    } else {
        initScrollReveals();
    }
})();
/* Compact card size choices; keep existing variant buttons and their handlers intact. */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.bestsellers .product-size-row, .shop-page .shop-card-sizes').forEach(row => {
        const options = Array.from(row.querySelectorAll('button[data-variant-id]'));
        if (!options.length) return;
        row.classList.add('pv-size-options');
        const productLink = row.closest('.product-card, .shop-product-card')?.querySelector('.product-name a, .shop-product-name a');
        if (!productLink) return;
        const more = document.createElement('a');
        more.href = productLink.href;
        more.className = 'pv-size-more';
        more.hidden = true;

        row.appendChild(more);

        let lastWidth = -1;

        function layout() {
            const width = row.clientWidth;
            if (!width) return;

            options.forEach(option => { option.hidden = false; });
            more.hidden = true;
            const widths = new Map(options.map(option => {
                const style = getComputedStyle(option);
                return [option, option.getBoundingClientRect().width +
                    (parseFloat(style.marginLeft) || 0) + (parseFloat(style.marginRight) || 0)];
            }));
            let total = Array.from(widths.values()).reduce((sum, value) => sum + value, 0);
            if (total <= width) return;
            const selected = options.find(option => option.matches('.selected, .active, [aria-pressed="true"]')) || options[0];
            const visible = new Set(options);
            more.hidden = false;
            more.textContent = '+1';
            for (let index = options.length - 1; index >= 0; index--) {
                if (total + more.getBoundingClientRect().width + 4 <= width) break;
                const option = options[index];
                if (option === selected || visible.size === 1) continue;
                visible.delete(option);
                total -= widths.get(option);
                more.textContent = '+' + (options.length - visible.size);
            }
            const count = options.length - visible.size;
            more.textContent = '+' + count;
            more.setAttribute('aria-label', 'View product details for ' + count + ' more sizes');
            options.forEach(option => { option.hidden = !visible.has(option); });
        }

        row.addEventListener('click', event => {
            if (!options.includes(event.target.closest('button')) || event.target.closest('button').disabled) return;

            layout();
        });
        if ('ResizeObserver' in window) {
            new ResizeObserver(() => {
                const width = row.clientWidth;
                if (width === lastWidth) return;
                lastWidth = width;
                layout();
            }).observe(row);
        } else {
            window.addEventListener('resize', layout, { passive: true });
        }
        if (document.fonts) document.fonts.ready.then(layout);
        layout();
    });
});