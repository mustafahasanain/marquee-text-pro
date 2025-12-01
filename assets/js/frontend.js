/**
 * Marquee Text Pro - Frontend Scripts
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    /**
     * Initialize marquee
     */
    function initMarquee($container) {
        const speed = parseInt($container.attr('data-speed')) || 50;
        const direction = $container.attr('data-direction') || 'left';
        const pauseOnHover = $container.attr('data-pause-hover') === 'true';
        
        const $content = $container.find('.mtp-marquee-content');
        const $texts = $content.find('.mtp-marquee-text');
        
        // Force layout recalculation for RTL text
        $content.css('opacity', '0');
        
        // Wait for fonts to load (especially important for Arabic)
        setTimeout(function() {
            // Calculate total width of both text spans
            let totalWidth = 0;
            $texts.each(function() {
                totalWidth += $(this).outerWidth(true);
            });
            
            // Use the larger of total width or container width
            const containerWidth = $container.width();
            const effectiveWidth = Math.max(totalWidth / 2, containerWidth);
            
            // Calculate duration based on content width and speed
            const duration = effectiveWidth / speed;
            
            // Apply animation duration
            $content.css({
                'animation-duration': duration + 's',
                'opacity': '1'
            });
            
            // Mark as loaded
            $container.addClass('mtp-loaded');
        }, 100);
    }

    /**
     * Initialize all marquees on page
     */
    function initAllMarquees() {
        $('.mtp-marquee-container').each(function() {
            const $this = $(this);
            
            // Skip if already initialized
            if ($this.hasClass('mtp-loaded')) {
                return;
            }
            
            initMarquee($this);
        });
    }

    /**
     * Reinitialize on window resize (debounced)
     */
    let resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            $('.mtp-marquee-container.mtp-loaded').each(function() {
                const $this = $(this);
                $this.removeClass('mtp-loaded');
                initMarquee($this);
            });
        }, 250);
    });

    /**
     * Initialize on document ready
     */
    $(document).ready(function() {
        initAllMarquees();
    });

    /**
     * Reinitialize for dynamically loaded content (AJAX, Elementor, etc.)
     */
    $(document).on('elementor/popup/show', function() {
        setTimeout(initAllMarquees, 100);
    });

    // Watch for new marquees added to the DOM
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            const $node = $(node);
                            
                            // Check if the node itself is a marquee
                            if ($node.hasClass('mtp-marquee-container')) {
                                initMarquee($node);
                            }
                            
                            // Check for marquees within the node
                            $node.find('.mtp-marquee-container').each(function() {
                                initMarquee($(this));
                            });
                        }
                    });
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    /**
     * Pause/resume on visibility change (performance optimization)
     */
    if (typeof document.hidden !== 'undefined') {
        document.addEventListener('visibilitychange', function() {
            $('.mtp-marquee-content').css({
                'animation-play-state': document.hidden ? 'paused' : 'running'
            });
        });
    }

})(jQuery);
