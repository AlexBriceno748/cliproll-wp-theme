/**
 * ClipRoll Theme - Navigation JavaScript
 * Handles mobile menu, navigation interactions, and accessibility
 */

(function($) {
    'use strict';

    // Initialize when DOM is ready
    $(document).ready(function() {
        initializeNavigation();
    });

    /**
     * Initialize navigation functionality
     */
    function initializeNavigation() {
        initializeMobileMenu();
        initializeDropdowns();
        initializeKeyboardNavigation();
        initializeSmoothScrolling();
        initializeActiveStates();
        initializeAccessibility();
    }

    /**
     * Initialize mobile menu functionality
     */
    function initializeMobileMenu() {
        const menuToggle = $('.menu-toggle');
        const mobileMenu = $('.mobile-menu-overlay');
        const hamburger = $('.hamburger');
        const body = $('body');

        // Toggle mobile menu
        menuToggle.on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const isOpen = mobileMenu.hasClass('active');
            
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        // Close menu when clicking on overlay
        mobileMenu.on('click', function(e) {
            if (e.target === this) {
                closeMobileMenu();
            }
        });

        // Close menu when clicking on close button
        $('.mobile-menu-close').on('click', function(e) {
            e.preventDefault();
            closeMobileMenu();
        });

        // Close menu when pressing Escape key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && mobileMenu.hasClass('active')) {
                closeMobileMenu();
            }
        });

        // Close menu when window is resized to desktop
        $(window).on('resize', function() {
            if ($(window).width() > 768 && mobileMenu.hasClass('active')) {
                closeMobileMenu();
            }
        });

        function openMobileMenu() {
            mobileMenu.addClass('active');
            hamburger.addClass('active');
            body.addClass('menu-open');
            menuToggle.attr('aria-expanded', 'true');
            
            // Focus first menu item for accessibility
            setTimeout(function() {
                mobileMenu.find('a').first().focus();
            }, 100);
        }

        function closeMobileMenu() {
            mobileMenu.removeClass('active');
            hamburger.removeClass('active');
            body.removeClass('menu-open');
            menuToggle.attr('aria-expanded', 'false');
            
            // Return focus to menu toggle
            menuToggle.focus();
        }
    }

    /**
     * Initialize dropdown menus
     */
    function initializeDropdowns() {
        const dropdowns = $('.user-dropdown');

        // Close dropdowns when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.user-menu').length) {
                dropdowns.removeClass('active');
            }
        });

        // Close dropdowns when pressing Escape
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                dropdowns.removeClass('active');
            }
        });

        // Handle user dropdown toggle clicks
        $('.user-toggle').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const dropdown = $(this).siblings('.user-dropdown');
            const isActive = dropdown.hasClass('active');
            
            // Close all other dropdowns
            dropdowns.not(dropdown).removeClass('active');
            
            // Toggle current dropdown
            dropdown.toggleClass('active');
            
            // Update aria-expanded
            $(this).attr('aria-expanded', !isActive);
        });
    }

    /**
     * Initialize keyboard navigation
     */
    function initializeKeyboardNavigation() {
        // Handle keyboard navigation in mobile menu
        $('.mobile-nav-menu').on('keydown', function(e) {
            const items = $(this).find('a');
            const currentIndex = items.index($(e.target));
            let nextIndex;

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    nextIndex = (currentIndex + 1) % items.length;
                    items.eq(nextIndex).focus();
                    break;
                    
                case 'ArrowUp':
                    e.preventDefault();
                    nextIndex = currentIndex === 0 ? items.length - 1 : currentIndex - 1;
                    items.eq(nextIndex).focus();
                    break;
                    
                case 'Home':
                    e.preventDefault();
                    items.first().focus();
                    break;
                    
                case 'End':
                    e.preventDefault();
                    items.last().focus();
                    break;
            }
        });

        // Handle keyboard navigation in user dropdown
        $('.user-dropdown').on('keydown', function(e) {
            const items = $(this).find('a');
            const currentIndex = items.index($(e.target));
            let nextIndex;

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    nextIndex = (currentIndex + 1) % items.length;
                    items.eq(nextIndex).focus();
                    break;
                    
                case 'ArrowUp':
                    e.preventDefault();
                    nextIndex = currentIndex === 0 ? items.length - 1 : currentIndex - 1;
                    items.eq(nextIndex).focus();
                    break;
                    
                case 'Escape':
                    e.preventDefault();
                    $(this).removeClass('active');
                    $('.user-toggle').focus();
                    break;
            }
        });

        // Handle keyboard navigation in search
        $('.search-form').on('keydown', function(e) {
            if (e.key === 'Escape') {
                e.preventDefault();
                $('.search-bar').removeClass('active');
                $('.search-toggle').focus();
            }
        });
    }

    /**
     * Initialize smooth scrolling
     */
    function initializeSmoothScrolling() {
        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            const href = $(this).attr('href');
            
            // Skip if it's just a hash
            if (href === '#') return;
            
            const target = $(href);
            if (target.length) {
                e.preventDefault();
                
                const offset = $('.site-header').outerHeight() || 0;
                const targetPosition = target.offset().top - offset;
                
                $('html, body').animate({
                    scrollTop: targetPosition
                }, 600, 'easeInOutCubic');
                
                // Update URL without page jump
                if (history.pushState) {
                    history.pushState(null, null, href);
                }
                
                // Focus target for accessibility
                setTimeout(function() {
                    target.focus();
                }, 700);
            }
        });

        // Smooth scroll for back to top button
        $('#back-to-top').on('click', function(e) {
            e.preventDefault();
            
            $('html, body').animate({
                scrollTop: 0
            }, 600, 'easeInOutCubic');
            
            // Focus first focusable element
            setTimeout(function() {
                $('a, button, input, textarea, select').first().focus();
            }, 700);
        });
    }

    /**
     * Initialize active states
     */
    function initializeActiveStates() {
        // Add active class to current menu item
        const currentPath = window.location.pathname;
        
        $('.nav-menu a, .mobile-nav-menu a').each(function() {
            const href = $(this).attr('href');
            
            if (href === currentPath || 
                (currentPath !== '/' && href !== '/' && currentPath.includes(href))) {
                $(this).addClass('active');
                $(this).attr('aria-current', 'page');
            }
        });

        // Handle scroll-based active states
        $(window).on('scroll', function() {
            const scrollTop = $(window).scrollTop();
            const header = $('.site-header');
            
            if (scrollTop > 100) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }
        });
    }

    /**
     * Initialize accessibility features
     */
    function initializeAccessibility() {
        // Add skip link functionality
        $('.skip-link').on('click', function(e) {
            e.preventDefault();
            
            const target = $($(this).attr('href'));
            if (target.length) {
                target.attr('tabindex', '-1').focus();
            }
        });

        // Handle focus management for modals and dropdowns
        let previousFocus = null;

        function trapFocus(element) {
            const focusableElements = element.find(
                'a, button, input, textarea, select, [tabindex]:not([tabindex="-1"])'
            );
            
            const firstElement = focusableElements.first();
            const lastElement = focusableElements.last();

            element.on('keydown', function(e) {
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement[0]) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement[0]) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                }
            });
        }

        // Apply focus trapping to mobile menu
        $('.mobile-menu').each(function() {
            trapFocus($(this));
        });

        // Apply focus trapping to user dropdown
        $('.user-dropdown').each(function() {
            trapFocus($(this));
        });

        // Handle focus restoration
        function saveFocus() {
            previousFocus = document.activeElement;
        }

        function restoreFocus() {
            if (previousFocus) {
                previousFocus.focus();
            }
        }

        // Save focus when opening modals/dropdowns
        $('.menu-toggle, .user-toggle, .search-toggle').on('click', function() {
            saveFocus();
        });

        // Restore focus when closing
        $('.mobile-menu-close, .search-bar .close').on('click', function() {
            setTimeout(restoreFocus, 100);
        });

        // Add ARIA labels and roles
        $('.menu-toggle').attr({
            'aria-label': 'Toggle mobile menu',
            'aria-expanded': 'false',
            'aria-controls': 'mobile-menu'
        });

        $('.user-toggle').attr({
            'aria-label': 'User menu',
            'aria-expanded': 'false',
            'aria-haspopup': 'true'
        });

        $('.search-toggle').attr({
            'aria-label': 'Toggle search',
            'aria-expanded': 'false',
            'aria-controls': 'search-bar'
        });

        $('.mobile-menu').attr('role', 'dialog');
        $('.user-dropdown').attr('role', 'menu');
        $('.search-bar').attr('role', 'search');

        // Add role to menu items
        $('.nav-menu a, .mobile-nav-menu a').attr('role', 'menuitem');
        $('.user-dropdown a').attr('role', 'menuitem');

        // Handle screen reader announcements
        function announceToScreenReader(message) {
            const announcement = $('<div>', {
                'aria-live': 'polite',
                'aria-atomic': 'true',
                'class': 'sr-only'
            }).text(message);
            
            $('body').append(announcement);
            
            setTimeout(function() {
                announcement.remove();
            }, 1000);
        }

        // Announce menu state changes
        $('.menu-toggle').on('click', function() {
            const isOpen = $('.mobile-menu-overlay').hasClass('active');
            announceToScreenReader(isOpen ? 'Mobile menu opened' : 'Mobile menu closed');
        });

        // Announce search state changes
        $('.search-toggle').on('click', function() {
            const isOpen = $('.search-bar').hasClass('active');
            announceToScreenReader(isOpen ? 'Search opened' : 'Search closed');
        });
    }

    /**
     * Utility function to check if element is visible
     */
    function isElementVisible(element) {
        const rect = element[0].getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    /**
     * Utility function to debounce function calls
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    /**
     * Add CSS for enhanced navigation
     */
    function addNavigationCSS() {
        const css = `
            <style>
                /* Enhanced mobile menu animations */
                .mobile-menu-overlay {
                    transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                
                .mobile-menu {
                    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                
                .mobile-menu-overlay.active .mobile-menu {
                    transform: scale(1);
                }
                
                /* Enhanced hamburger animation */
                .hamburger {
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                
                .hamburger.active:nth-child(1) {
                    transform: rotate(45deg) translate(6px, 6px);
                }
                
                .hamburger.active:nth-child(2) {
                    opacity: 0;
                    transform: translateX(-20px);
                }
                
                .hamburger.active:nth-child(3) {
                    transform: rotate(-45deg) translate(6px, -6px);
                }
                
                /* Enhanced dropdown animations */
                .user-dropdown, .search-bar {
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                
                /* Focus styles for accessibility */
                a:focus, button:focus, input:focus, textarea:focus, select:focus {
                    outline: 2px solid var(--cliproll-primary);
                    outline-offset: 2px;
                }
                
                /* Skip link */
                .skip-link {
                    position: absolute;
                    top: -40px;
                    left: 6px;
                    background: var(--cliproll-primary);
                    color: var(--cliproll-white);
                    padding: 8px 16px;
                    text-decoration: none;
                    border-radius: 4px;
                    z-index: 10000;
                    transition: top 0.3s ease;
                }
                
                .skip-link:focus {
                    top: 6px;
                }
                
                /* Screen reader only */
                .sr-only {
                    position: absolute;
                    width: 1px;
                    height: 1px;
                    padding: 0;
                    margin: -1px;
                    overflow: hidden;
                    clip: rect(0, 0, 0, 0);
                    white-space: nowrap;
                    border: 0;
                }
                
                /* Enhanced header scroll effect */
                .site-header.scrolled {
                    background: rgba(15, 15, 35, 0.98);
                    backdrop-filter: blur(30px);
                    -webkit-backdrop-filter: blur(30px);
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
                }
                
                /* Active menu item styles */
                .nav-menu a.active,
                .mobile-nav-menu a.active {
                    color: var(--cliproll-primary);
                    font-weight: 600;
                }
                
                /* Enhanced touch targets for mobile */
                @media (max-width: 768px) {
                    .nav-menu a,
                    .mobile-nav-menu a,
                    .header-btn {
                        min-height: 44px;
                        min-width: 44px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                }
            </style>
        `;
        
        $('head').append(css);
    }

    // Add CSS when DOM is ready
    $(document).ready(function() {
        addNavigationCSS();
    });

    // Debounce scroll events for better performance
    $(window).on('scroll', debounce(function() {
        // Handle scroll-based effects
    }, 100));

})(jQuery); 