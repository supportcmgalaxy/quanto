/**
 * CMR Cart Badge Sync
 * Automatically updates the nav badge count when cart changes.
 * Works by intercepting the fetch() call made by the custom cart.
 */
(function() {
    function syncCartBadgeAndVisibility(count) {
        var parsed = parseInt(count, 10);
        if (isNaN(parsed) || parsed < 0) parsed = 0;

        document.querySelectorAll('.cmr-nav-cart-badge-count').forEach(function(b) {
            b.textContent = parsed;
        });

        document.querySelectorAll('.cmr-nav-cart-container, .cmr-nav-cart-container-black').forEach(function(cart) {
            var widget = cart.closest('.elementor-widget');
            if (parsed > 0) {
                cart.classList.remove('cmr-nav-cart-empty');
                if (widget) widget.style.setProperty('display', 'inline-flex', 'important');
            } else {
                cart.classList.add('cmr-nav-cart-empty');
                if (widget) widget.style.setProperty('display', 'none', 'important');
            }
        });
    }

    function syncVisibilityFromDom() {
        var badges = document.querySelectorAll('.cmr-nav-cart-badge-count');
        if (!badges.length) return;
        var count = parseInt(badges[0].textContent, 10);
        if (isNaN(count) || count < 0) count = 0;
        document.querySelectorAll('.cmr-nav-cart-container, .cmr-nav-cart-container-black').forEach(function(cart) {
            var widget = cart.closest('.elementor-widget');
            if (count > 0) {
                cart.classList.remove('cmr-nav-cart-empty');
                if (widget) widget.style.setProperty('display', 'inline-flex', 'important');
            } else {
                cart.classList.add('cmr-nav-cart-empty');
                if (widget) widget.style.setProperty('display', 'none', 'important');
            }
        });
    }

    window.cmrSyncNavCart = syncCartBadgeAndVisibility;

    // Patch fetch to intercept cart AJAX responses
    var originalFetch = window.fetch;
    window.fetch = function() {
        var args = arguments;
        return originalFetch.apply(this, args).then(function(response) {
            var clone = response.clone();
            var url = (typeof args[0] === 'string') ? args[0] : (args[0] && args[0].url ? args[0].url : '');
            if (url.indexOf('admin-ajax.php') !== -1 || url.indexOf('wc-ajax=') !== -1) {
                clone.json().then(function(data) {
                    if (data && data.success && typeof data.data === 'object') {
                        if (typeof data.data.cart_count !== 'undefined') {
                            syncCartBadgeAndVisibility(data.data.cart_count);
                        }
                        if (data.data.html && typeof data.data.html === 'string') {
                            var match = data.data.html.match(/Shopping\s+Cart\s*\((\d+)\s*items?\)/i);
                            if (match) {
                                syncCartBadgeAndVisibility(match[1]);
                            }
                            if (data.data.html.indexOf('currently empty') !== -1) {
                                syncCartBadgeAndVisibility(0);
                            }
                        }
                    } else if (data && data.fragments && data.fragments['div.cmr-nav-cart-badge']) {
                        var m = data.fragments['div.cmr-nav-cart-badge'].match(/>(\d+)</);
                        if (m) {
                            syncCartBadgeAndVisibility(m[1]);
                        }
                    }
                }).catch(function() { /* ignore parse errors */ });
            }
            return response;
        });
    };

    // Sync visibility on standard WooCommerce jQuery cart events (Download Report / Add to Cart / Remove / Fragment Refresh)
    function bindWooCartEvents() {
        if (window.jQuery) {
            window.jQuery(document.body).on('added_to_cart removed_from_cart wc_fragments_refreshed wc_fragments_loaded', function() {
                syncVisibilityFromDom();
            });
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindWooCartEvents);
    } else {
        bindWooCartEvents();
    }
})();
