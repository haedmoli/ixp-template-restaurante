/**
 * @file
 * Site header behaviors.
 */

(function (Drupal, once) {
    'use strict';

    Drupal.behaviors.siteHeader = {
        attach: function (context, settings) {
            const headers = once('site-header-behavior', '.site-header', context);

            headers.forEach(header => {
                const mobileToggle = header.querySelector('.mobile-nav-toggle');
                const primaryNav = header.querySelector('.primary-nav');

                // Scroll Background and Shadow
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 20) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                });

                // initial check
                if (window.scrollY > 20) {
                    header.classList.add('scrolled');
                }

                // Mobile Menu Toggle
                if (mobileToggle && primaryNav) {
                    mobileToggle.addEventListener('click', () => {
                        const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';

                        mobileToggle.setAttribute('aria-expanded', !isExpanded);
                        primaryNav.classList.toggle('open');
                    });

                    // Close on link click
                    const navLinks = primaryNav.querySelectorAll('.nav-link');
                    navLinks.forEach(link => {
                        link.addEventListener('click', () => {
                            mobileToggle.setAttribute('aria-expanded', 'false');
                            primaryNav.classList.remove('open');
                        });
                    });
                }
            });
        }
    };
})(Drupal, once);
