/**
 * Travel Agency Landing Theme Navigation JavaScript
 */

(function() {
    'use strict';

    // Get all the elements we need
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenuContainer = document.querySelector('.primary-menu-container');
    const primaryMenu = document.querySelector('.primary-menu');

    // If menu toggle exists, add click event
    if (menuToggle && primaryMenuContainer) {
        menuToggle.addEventListener('click', function() {
            // Toggle the 'toggled' class on the menu container
            primaryMenuContainer.classList.toggle('toggled');
            
            // Toggle ARIA expanded attribute
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (menuToggle && primaryMenuContainer) {
            const isClickInsideMenu = primaryMenuContainer.contains(event.target);
            const isClickOnToggle = menuToggle.contains(event.target);
            
            if (!isClickInsideMenu && !isClickOnToggle && primaryMenuContainer.classList.contains('toggled')) {
                primaryMenuContainer.classList.remove('toggled');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // Handle escape key to close menu
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && menuToggle && primaryMenuContainer) {
            if (primaryMenuContainer.classList.contains('toggled')) {
                primaryMenuContainer.classList.remove('toggled');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        }
    });

    // Add smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            const targetId = this.getAttribute('href');
            
            // Skip if it's just "#"
            if (targetId === '#') {
                return;
            }
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                event.preventDefault();
                
                // Close mobile menu if open
                if (primaryMenuContainer && primaryMenuContainer.classList.contains('toggled')) {
                    primaryMenuContainer.classList.remove('toggled');
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
                
                // Smooth scroll to target
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add scroll effect to header
    const header = document.querySelector('.site-header');
    if (header) {
        let lastScrollTop = 0;
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Add/remove shadow based on scroll position
            if (scrollTop > 10) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScrollTop = scrollTop;
        });
    }

})();