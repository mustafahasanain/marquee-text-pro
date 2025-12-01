/**
 * Marquee Text Pro - Admin Scripts
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    /**
     * Initialize color pickers
     */
    function initColorPickers() {
        if ($.fn.wpColorPicker) {
            $('.mtp-color-picker').wpColorPicker({
                change: function() {
                    updateLivePreview();
                }
            });
        }
    }

    /**
     * Initialize range sliders
     */
    function initRangeSliders() {
        $('.mtp-range-slider').on('input change', function() {
            const $this = $(this);
            const value = $this.val();
            const valueId = $this.attr('id') + '-value';
            $('#' + valueId).text(value);
            
            updateLivePreview();
        });
    }

    /**
     * Initialize character counter
     */
    function initCharCounter() {
        const $textarea = $('#mtp-marquee-text');
        const $counter = $('#mtp-char-count');
        
        if ($textarea.length && $counter.length) {
            function updateCounter() {
                const count = $textarea.val().length;
                $counter.text(count);
            }
            
            updateCounter();
            $textarea.on('input', updateCounter);
        }
    }

    /**
     * Update live preview
     */
    function updateLivePreview() {
        const $container = $('#mtp-preview-container');
        if (!$container.length) return;
        
        const text = $('#mtp-marquee-text').val() || 'Enter text to see preview...';
        const speed = $('#mtp-speed').val() || 50;
        const direction = $('#mtp-direction').val() || 'left';
        const pauseOnHover = $('#mtp-pause-hover').is(':checked');
        const bgColor = $('#mtp-bg-color').val() || '#ffffff';
        const textColor = $('#mtp-text-color').val() || '#000000';
        const fontSize = $('#mtp-font-size').val() || 16;
        const padding = $('#mtp-padding').val() || 10;
        
        // Update preview styles
        $container.css({
            'background-color': bgColor,
            'color': textColor,
            'font-size': fontSize + 'px',
            'padding': padding + 'px 15px'
        });
        
        // Update text
        $('#mtp-preview-text, #mtp-preview-text-clone').text(text);
        
        // Calculate animation duration
        const $content = $container.find('.mtp-marquee-content');
        const textWidth = $('#mtp-preview-text').first().outerWidth() || 200;
        const duration = textWidth / speed;
        
        // Apply animation
        const animationName = direction === 'left' ? 'mtp-scroll-left' : 'mtp-scroll-right';
        $content.css({
            'animation-name': animationName,
            'animation-duration': duration + 's'
        });
        
        // Pause on hover
        if (pauseOnHover) {
            $container.off('mouseenter mouseleave').on('mouseenter', function() {
                $content.css('animation-play-state', 'paused');
            }).on('mouseleave', function() {
                $content.css('animation-play-state', 'running');
            });
        } else {
            $container.off('mouseenter mouseleave');
            $content.css('animation-play-state', 'running');
        }
    }

    /**
     * Show notification
     */
    function showNotification(message, type) {
        type = type || 'success';
        
        const $notification = $('<div class="mtp-notification ' + type + '">' + message + '</div>');
        $('body').append($notification);
        
        setTimeout(function() {
            $notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    /**
     * Save marquee
     */
    function saveMarquee() {
        const $saveBtn = $('#mtp-save-btn');
        const $spinner = $('.mtp-form-actions .spinner');
        const marqueeId = $('#mtp-marquee-id').val();
        const marqueeText = $('#mtp-marquee-text').val();
        
        if (!marqueeText.trim()) {
            showNotification('Please enter marquee text', 'error');
            return;
        }
        
        const settings = {
            speed: $('#mtp-speed').val(),
            direction: $('#mtp-direction').val(),
            pause_on_hover: $('#mtp-pause-hover').is(':checked'),
            background_color: $('#mtp-bg-color').val(),
            text_color: $('#mtp-text-color').val(),
            font_size: $('#mtp-font-size').val(),
            padding: $('#mtp-padding').val()
        };
        
        // Show loading
        $saveBtn.prop('disabled', true);
        $spinner.addClass('is-active');
        
        $.ajax({
            url: mtpAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'mtp_save_marquee',
                nonce: mtpAdmin.nonce,
                marquee_id: marqueeId,
                marquee_text: marqueeText,
                settings: settings
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    
                    // Update marquee ID if new
                    if (!marqueeId && response.data.marquee_id) {
                        $('#mtp-marquee-id').val(response.data.marquee_id);
                        
                        // Update URL
                        const newUrl = window.location.href.split('?')[0] + '?page=marquee-text-pro-add&id=' + response.data.marquee_id;
                        window.history.pushState({}, '', newUrl);
                        
                        // Show shortcode
                        const shortcodeHtml = '<div class="mtp-form-card"><h2>Shortcode</h2><p class="description">Copy and paste this shortcode anywhere on your site</p><div class="mtp-shortcode-display"><code>' + response.data.shortcode + '</code><button type="button" class="button mtp-copy-shortcode-btn"><span class="dashicons dashicons-clipboard"></span> Copy</button></div></div>';
                        $('.mtp-sidebar-panel').prepend(shortcodeHtml);
                    }
                } else {
                    showNotification(response.data.message || 'Failed to save marquee', 'error');
                }
            },
            error: function() {
                showNotification('Network error. Please try again.', 'error');
            },
            complete: function() {
                $saveBtn.prop('disabled', false);
                $spinner.removeClass('is-active');
            }
        });
    }

    /**
     * Delete marquee
     */
    function deleteMarquee(marqueeId) {
        if (!confirm(mtpAdmin.confirm_delete)) {
            return;
        }
        
        $.ajax({
            url: mtpAdmin.ajax_url,
            type: 'POST',
            data: {
                action: 'mtp_delete_marquee',
                nonce: mtpAdmin.nonce,
                marquee_id: marqueeId
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    $('[data-marquee-id="' + marqueeId + '"]').fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if no marquees left
                        if ($('.mtp-marquee-card').length === 0) {
                            location.reload();
                        }
                    });
                } else {
                    showNotification(response.data.message || 'Failed to delete marquee', 'error');
                }
            },
            error: function() {
                showNotification('Network error. Please try again.', 'error');
            }
        });
    }

    /**
     * Copy to clipboard
     */
    function copyToClipboard(text, $btn) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                const originalText = $btn.html();
                $btn.addClass('copied').html('<span class="dashicons dashicons-yes"></span> Copied!');
                
                setTimeout(function() {
                    $btn.removeClass('copied').html(originalText);
                }, 2000);
            }).catch(function() {
                fallbackCopy(text, $btn);
            });
        } else {
            fallbackCopy(text, $btn);
        }
    }

    /**
     * Fallback copy method
     */
    function fallbackCopy(text, $btn) {
        const $temp = $('<textarea>');
        $('body').append($temp);
        $temp.val(text).select();
        
        try {
            document.execCommand('copy');
            const originalText = $btn.html();
            $btn.addClass('copied').html('<span class="dashicons dashicons-yes"></span> Copied!');
            
            setTimeout(function() {
                $btn.removeClass('copied').html(originalText);
            }, 2000);
        } catch (err) {
            showNotification('Failed to copy. Please copy manually.', 'error');
        }
        
        $temp.remove();
    }

    /**
     * Initialize on document ready
     */
    $(document).ready(function() {
        initColorPickers();
        initRangeSliders();
        initCharCounter();
        
        // Update preview on text input
        $('#mtp-marquee-text, #mtp-direction, #mtp-pause-hover').on('input change', updateLivePreview);
        
        // Initial preview update
        updateLivePreview();
        
        // Save button
        $(document).on('click', '#mtp-save-btn', function(e) {
            e.preventDefault();
            saveMarquee();
        });
        
        // Delete button
        $(document).on('click', '.mtp-delete-btn', function(e) {
            e.preventDefault();
            const marqueeId = $(this).attr('data-marquee-id');
            deleteMarquee(marqueeId);
        });
        
        // Copy shortcode button
        $(document).on('click', '.mtp-copy-btn, .mtp-copy-shortcode-btn', function(e) {
            e.preventDefault();
            const $this = $(this);
            let shortcode;
            
            if ($this.hasClass('mtp-copy-shortcode-btn')) {
                shortcode = $this.prev('code').text();
            } else {
                shortcode = $this.attr('data-shortcode');
            }
            
            copyToClipboard(shortcode, $this);
        });
        
        // Shortcode input click to select
        $(document).on('click', '.mtp-shortcode-input', function() {
            $(this).select();
        });
    });

})(jQuery);
