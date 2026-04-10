/**
 * creditauto — Theme JS
 * Navigation, description toggle, logo scroll
 */
(function () {
    'use strict';

    // Logo scroll effect (same as LP: class on <header>)
    var header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    var menuToggle = document.querySelector('.menu-toggle');
    var headerNav = document.querySelector('.header-nav');

    // Dropdown menu
    var dropdownItems = document.querySelectorAll('.nav-menu > .has-children');
    var closeTimer = null;

    function isMobileMenu() {
        return menuToggle && window.getComputedStyle(menuToggle).display !== 'none';
    }

    function closeAllDropdowns(except) {
        dropdownItems.forEach(function (el) {
            if (el !== except) el.classList.remove('is-open');
        });
    }

    // Hamburger: toggle menu + reset dropdowns on close
    if (menuToggle && headerNav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = headerNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', isOpen);
            if (!isOpen) closeAllDropdowns();
        });
    }

    dropdownItems.forEach(function (item) {
        var link = item.querySelector(':scope > a');

        // Hover: only for real mouse — ignores synthetic touch events
        item.addEventListener('pointerenter', function (e) {
            if (e.pointerType !== 'mouse') return;
            clearTimeout(closeTimer);
            closeAllDropdowns(item);
            item.classList.add('is-open');
        });

        item.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse') return;
            closeTimer = setTimeout(function () {
                item.classList.remove('is-open');
            }, 200);
        });

        // Click/tap on parent link
        if (link) {
            link.addEventListener('click', function (e) {
                if (isMobileMenu()) {
                    // Mobile: always toggle, never navigate from parent
                    e.preventDefault();
                    item.classList.toggle('is-open');
                    closeAllDropdowns(item.classList.contains('is-open') ? item : undefined);
                    return;
                }
                // Desktop: first tap opens, second tap navigates
                if (item.classList.contains('is-open')) return;
                e.preventDefault();
                closeAllDropdowns(item);
                item.classList.add('is-open');
            });
        }
    });

    // Close on click/tap outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.has-children')) {
            closeAllDropdowns();
        }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });

    // Group headings: prevent navigation on click
    document.querySelectorAll('.menu-group-heading > a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });

    // Mobile: first dropdown ("Nos credits") open by default when menu opens
    if (menuToggle && headerNav) {
        menuToggle.addEventListener('click', function () {
            // After toggle, if menu just opened, expand first dropdown
            if (headerNav.classList.contains('is-open')) {
                var firstDropdown = headerNav.querySelector('.nav-menu > .has-children');
                if (firstDropdown && !firstDropdown.classList.contains('is-open')) {
                    firstDropdown.classList.add('is-open');
                }
            }
        });
    }

    // CTA button: close mobile menu on click
    var ctaLink = document.querySelector('.menu-cta > a');
    if (ctaLink && headerNav && menuToggle) {
        ctaLink.addEventListener('click', function () {
            if (isMobileMenu()) {
                headerNav.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
                closeAllDropdowns();
            }
        });
    }

    // Description "Lire la suite" toggle
    document.querySelectorAll('.description-toggle').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var target = document.querySelector(btn.dataset.target || '.description-full');
            if (target) {
                target.classList.toggle('open');
                btn.textContent = target.classList.contains('open') ? 'Lire moins' : 'Lire la suite';
            }
        });
    });
})();
