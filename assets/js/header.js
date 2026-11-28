/**
 * Header Interactions - SS Healing Rays
 * Handles sticky scroll elevation and navbar shrink with Bootstrap 5
 */

(function () {
    'use strict';

    function initHeader() {
        const header = document.getElementById('siteHeader');

        if (header) {
            const handleScroll = () => {
                if (window.scrollY > 20) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            };
            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();
        }

        // Direct redirection for Services menu item
        const servicesToggle = document.getElementById('servicesMegaMenuToggle');
        if (servicesToggle) {
            servicesToggle.addEventListener('click', function (e) {
                const targetUrl = this.getAttribute('href');
                if (targetUrl && targetUrl !== '#' && targetUrl !== '') {
                    window.location.href = targetUrl;
                }
            });
        }

        // Mobile Drawer Link Handling: For in-page anchor links, close the drawer so target section is visible
        const mobileDrawerEl = document.getElementById('mobileDrawer');
        if (mobileDrawerEl) {
            const drawerLinks = mobileDrawerEl.querySelectorAll('a[href]');
            drawerLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (!href || href === '#' || href.startsWith('tel:') || href.startsWith('mailto:')) return;

                    // If it's a hash link on the current page, close the drawer smoothly
                    const hashIndex = href.indexOf('#');
                    if (hashIndex !== -1) {
                        const linkPath = href.substring(0, hashIndex).replace(/^\/|\/$/g, '');
                        const currentPath = window.location.pathname.replace(/^\/|\/$/g, '');
                        
                        if (linkPath === '' || linkPath === currentPath) {
                            if (typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                                const instance = bootstrap.Offcanvas.getInstance(mobileDrawerEl);
                                if (instance) {
                                    instance.hide();
                                }
                            }
                        }
                    }
                });
            });
        }

        // Global In-Page Section Scroll & Base-HREF Protection
        // Intercepts in-page hash links to prevent <base href="/"> from navigating to homepage with reload
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href*="#"]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href === '#' || href.startsWith('tel:') || href.startsWith('mailto:')) return;

            // Skip Bootstrap modal triggers
            if (link.hasAttribute('data-bs-toggle') || link.hasAttribute('data-bs-target')) return;

            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const hash = href.substring(hashIndex);
            const targetId = hash.substring(1);
            if (!targetId) return;

            // Check if link is intended for the current page
            const linkPath = href.substring(0, hashIndex).replace(/^\/|\/$/g, '');
            const currentPath = window.location.pathname.replace(/^\/|\/$/g, '');

            if (linkPath === '' || linkPath === currentPath || href.startsWith('#')) {
                const targetEl = document.getElementById(targetId);
                if (targetEl) {
                    e.preventDefault();
                    const headerEl = document.getElementById('siteHeader');
                    const headerHeight = headerEl ? headerEl.offsetHeight : 70;
                    const elementPosition = targetEl.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerHeight - 16;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });

                    if (window.history && window.history.pushState) {
                        const newUrl = window.location.pathname + window.location.search + hash;
                        window.history.pushState(null, null, newUrl);
                    }
                }
            }
        });

        // Smooth scroll on direct load or refresh if hash is in URL
        if (window.location.hash) {
            const initialTargetId = window.location.hash.substring(1);
            if (initialTargetId) {
                setTimeout(function () {
                    const targetEl = document.getElementById(initialTargetId);
                    if (targetEl) {
                        const headerEl = document.getElementById('siteHeader');
                        const headerHeight = headerEl ? headerEl.offsetHeight : 70;
                        const elementPosition = targetEl.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - headerHeight - 16;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                }, 200);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeader);
    } else {
        initHeader();
    }
})();
