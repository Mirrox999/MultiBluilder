(function($) {
    'use strict';

    // Main MultiBuilder Public Class
    class MultiBuilderPublic {
        constructor() {
            this.settings = multibuilder_public.settings || {};
            this.init();
        }

        init() {
            this.setupAnimations();
            this.setupInteractions();
            this.setupLazyLoading();
            this.setupResponsive();
            this.setupAccessibility();
        }

        /**
         * Setup animations for elements
         */
        setupAnimations() {
            if (!this.settings.enable_animations) {
                return;
            }

            // Fade in animation on scroll
            this.setupScrollAnimations();
            
            // Button hover effects
            this.setupButtonEffects();
        }

        setupScrollAnimations() {
            const animatedElements = $('.multibuilder-content [class*="mb-"], .multibuilder-shortcode-content [class*="mb-"]');
            
            if (animatedElements.length === 0) {
                return;
            }

            // Intersection Observer for scroll animations
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            $(entry.target).addClass('mb-fade-in');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                });

                animatedElements.each(function() {
                    observer.observe(this);
                });
            } else {
                // Fallback for older browsers
                $(window).on('scroll', this.debounce(() => {
                    animatedElements.each(function() {
                        if ($(this).isInViewport() && !$(this).hasClass('mb-fade-in')) {
                            $(this).addClass('mb-fade-in');
                        }
                    });
                }, 100));
            }
        }

        setupButtonEffects() {
            $('.mb-button, .mb-btn-default').each(function() {
                const $button = $(this);
                
                // Add ripple effect on click
                $button.on('click', function(e) {
                    const ripple = $('<span class="mb-ripple"></span>');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.css({
                        width: size,
                        height: size,
                        left: x,
                        top: y
                    });
                    
                    $button.append(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        }

        /**
         * Setup interactive elements
         */
        setupInteractions() {
            this.setupFormHandling();
            this.setupTemplateLoading();
            this.setupTooltips();
        }

        setupFormHandling() {
            $('.multibuilder-content form, .multibuilder-shortcode-content form').on('submit', (e) => {
                e.preventDefault();
                this.handleFormSubmission(e.target);
            });
        }

        handleFormSubmission(form) {
            const $form = $(form);
            const formData = new FormData(form);
            
            // Show loading state
            const $submitBtn = $form.find('[type="submit"]');
            const originalText = $submitBtn.text();
            $submitBtn.text('Sending...').prop('disabled', true);
            
            $.ajax({
                url: multibuilder_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'multibuilder_public_handler',
                    nonce: multibuilder_public.nonce,
                    mb_action: 'submit_form',
                    form_data: this.serializeForm(form)
                },
                success: (response) => {
                    if (response.success) {
                        this.showMessage('success', response.data.message || 'Form submitted successfully!');
                        form.reset();
                    } else {
                        this.showMessage('error', response.data || 'An error occurred.');
                    }
                },
                error: () => {
                    this.showMessage('error', 'Network error. Please try again.');
                },
                complete: () => {
                    $submitBtn.text(originalText).prop('disabled', false);
                }
            });
        }

        setupTemplateLoading() {
            $('[data-mb-template]').each(function() {
                const $element = $(this);
                const templateId = $element.data('mb-template');
                
                if (templateId) {
                    $element.on('click', () => {
                        this.loadTemplate(templateId, $element);
                    });
                }
            });
        }

        loadTemplate(templateId, $target) {
            $target.html('<div class="multibuilder-loading"><span class="multibuilder-spinner"></span> Loading...</div>');
            
            $.ajax({
                url: multibuilder_public.ajax_url,
                type: 'POST',
                data: {
                    action: 'multibuilder_public_handler',
                    nonce: multibuilder_public.nonce,
                    mb_action: 'load_template',
                    template_id: templateId
                },
                success: (response) => {
                    if (response.success) {
                        $target.html(response.data.content);
                        this.reinitializeElements($target);
                    } else {
                        $target.html('<div class="multibuilder-error">Template could not be loaded.</div>');
                    }
                },
                error: () => {
                    $target.html('<div class="multibuilder-error">Network error loading template.</div>');
                }
            });
        }

        setupTooltips() {
            $('[data-mb-tooltip]').each(function() {
                const $element = $(this);
                const tooltipText = $element.data('mb-tooltip');
                
                $element.on('mouseenter', function() {
                    const tooltip = $(`<div class="mb-tooltip">${tooltipText}</div>`);
                    $('body').append(tooltip);
                    
                    const rect = this.getBoundingClientRect();
                    tooltip.css({
                        position: 'absolute',
                        top: rect.bottom + window.scrollY + 5,
                        left: rect.left + window.scrollX + (rect.width / 2) - (tooltip.outerWidth() / 2),
                        zIndex: 9999
                    });
                });
                
                $element.on('mouseleave', function() {
                    $('.mb-tooltip').remove();
                });
            });
        }

        /**
         * Setup lazy loading for images
         */
        setupLazyLoading() {
            const images = $('.multibuilder-content img, .multibuilder-shortcode-content img');
            
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            if (img.dataset.src) {
                                img.src = img.dataset.src;
                                img.removeAttribute('data-src');
                            }
                            img.classList.add('mb-loaded');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                images.each(function() {
                    imageObserver.observe(this);
                });
            }
        }

        /**
         * Setup responsive behavior
         */
        setupResponsive() {
            this.handleResponsiveImages();
            this.handleResponsiveText();
            
            $(window).on('resize', this.debounce(() => {
                this.handleResponsiveImages();
                this.handleResponsiveText();
            }, 250));
        }

        handleResponsiveImages() {
            $('.mb-responsive-image').each(function() {
                const $img = $(this);
                const containerWidth = $img.parent().width();
                
                if (containerWidth < 480) {
                    $img.addClass('mb-mobile');
                } else {
                    $img.removeClass('mb-mobile');
                }
            });
        }

        handleResponsiveText() {
            const windowWidth = $(window).width();
            
            $('.multibuilder-content, .multibuilder-shortcode-content').each(function() {
                const $container = $(this);
                
                if (windowWidth < 768) {
                    $container.addClass('mb-mobile-view');
                } else {
                    $container.removeClass('mb-mobile-view');
                }
            });
        }

        /**
         * Setup accessibility features
         */
        setupAccessibility() {
            // Add ARIA labels to buttons without text
            $('.mb-button:empty, .mb-btn-default:empty').each(function() {
                if (!$(this).attr('aria-label')) {
                    $(this).attr('aria-label', 'Button');
                }
            });

            // Add keyboard navigation for custom elements
            $('.mb-button, .mb-btn-default').each(function() {
                if (!$(this).attr('tabindex')) {
                    $(this).attr('tabindex', '0');
                }
            });

            // Handle keyboard navigation
            $('.mb-button, .mb-btn-default').on('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(this).click();
                }
            });

            // Focus management
            $('.mb-button, .mb-btn-default').on('focus', function() {
                $(this).addClass('mb-focused');
            }).on('blur', function() {
                $(this).removeClass('mb-focused');
            });
        }

        /**
         * Utility functions
         */
        serializeForm(form) {
            const formData = new FormData(form);
            const data = {};
            
            for (let [key, value] of formData.entries()) {
                if (data[key]) {
                    if (Array.isArray(data[key])) {
                        data[key].push(value);
                    } else {
                        data[key] = [data[key], value];
                    }
                } else {
                    data[key] = value;
                }
            }
            
            return data;
        }

        showMessage(type, message) {
            const messageClass = type === 'success' ? 'mb-message-success' : 'mb-message-error';
            const messageHtml = `<div class="mb-message ${messageClass}">${message}</div>`;
            
            $('body').append(messageHtml);
            
            const $message = $('.mb-message').last();
            $message.fadeIn();
            
            setTimeout(() => {
                $message.fadeOut(() => {
                    $message.remove();
                });
            }, 5000);
        }

        reinitializeElements($container) {
            // Reinitialize animations and interactions for dynamically loaded content
            if (this.settings.enable_animations) {
                $container.find('[class*="mb-"]').addClass('mb-fade-in');
            }
            
            // Reinitialize tooltips
            $container.find('[data-mb-tooltip]').each(function() {
                // Setup tooltip for this element
            });
            
            // Reinitialize forms
            $container.find('form').on('submit', (e) => {
                e.preventDefault();
                this.handleFormSubmission(e.target);
            });
        }

        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    }

    // jQuery plugin for viewport detection
    $.fn.isInViewport = function() {
        const elementTop = $(this).offset().top;
        const elementBottom = elementTop + $(this).outerHeight();
        const viewportTop = $(window).scrollTop();
        const viewportBottom = viewportTop + $(window).height();
        
        return elementBottom > viewportTop && elementTop < viewportBottom;
    };

    // Initialize when document is ready
    $(document).ready(() => {
        if ($('.multibuilder-content, .multibuilder-shortcode-content, .multibuilder-template-content').length > 0) {
            new MultiBuilderPublic();
        }
    });

})(jQuery);