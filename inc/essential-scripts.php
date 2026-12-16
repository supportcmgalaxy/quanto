<?php
/**
 * @Packge     : Quanto
 * @Version    : 1.0
 * @Author     : Mirrortheme
 * @Author URI : https://mirrortheme.com/
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'quanto_is_cmr_home' ) ) {
    function quanto_is_cmr_home() {
        return ( is_front_page() || is_home() || ( function_exists( 'get_queried_object_id' ) && (int) get_queried_object_id() === 14 ) || ( ! empty( $_SERVER['REQUEST_URI'] ) && ( $_SERVER['REQUEST_URI'] === '/' || strpos( $_SERVER['REQUEST_URI'], '/?' ) === 0 ) ) );
    }
}
if ( ! function_exists( 'quanto_is_woocommerce_context' ) ) {
    function quanto_is_woocommerce_context() {
        return ( ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) || ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'is_account_page' ) && is_account_page() ) || ( function_exists( 'is_product' ) && is_product() ) );
    }
}
if ( ! function_exists( 'quanto_is_elementor_edit' ) ) {
    function quanto_is_elementor_edit() {
        return function_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode();
    }
}
if ( ! function_exists( 'quanto_get_placeholder_image_uri' ) ) {
    /**
     * Return local SVG placeholder URI so fallback thumbnails make zero third-party requests.
     */
    function quanto_get_placeholder_image_uri() {
        return get_theme_file_uri( '/assets/img/placeholder.svg' );
    }
}

/**
 * Enqueue scripts and styles.
 */
function quanto_essential_scripts() {

	$quanto_theme_ver     = wp_get_theme()->get( 'Version' ) ?: '1.0.8';
	$quanto_style_path    = get_stylesheet_directory() . '/style.css';
	$quanto_style_version = file_exists( $quanto_style_path ) ? filemtime( $quanto_style_path ) : $quanto_theme_ver;
	wp_enqueue_style( 'quanto-style', get_stylesheet_uri(), array(), $quanto_style_version );
    wp_enqueue_style( 'cmr-mobile-menu-css', get_theme_file_uri( '/assets/css/cmr-mobile-menu.css' ), array(), $quanto_theme_ver );

    // Instrument Sans (Self-hosted local font - 0 external network requests)
    wp_enqueue_style( 'quanto-fonts', get_theme_file_uri( '/assets/css/instrument-sans.css' ), array(), $quanto_theme_ver );

    // Bootstrap Style
    wp_enqueue_style( 'bootstrap-style', get_theme_file_uri( '/assets/css/bootstrap.min.css' ), array(), '5.3.3' );

    // Fontawesome Style
    wp_enqueue_style( 'fontawesome-style', get_theme_file_uri( '/assets/css/all.css' ), array(), '6.7.2' );

    // remixicon Style
    wp_enqueue_style( 'remixicon-style', get_theme_file_uri( '/assets/css/remixicon.css' ), array(), '2.0' );

    // Bootstrap Icons Style - Removed (0 icons used in the project, saves ~300KB font files)
    // wp_enqueue_style( 'bootstrap-icons-style', get_theme_file_uri( '/assets/css/bootstrap-icons.min.css' ), array(), '1.11.3' );

    // magnific popup Style - register instead of enqueue globally
    wp_register_style( 'magnific-popup-style', get_theme_file_uri( '/assets/css/magnific-popup.css' ), array(), $quanto_theme_ver );

    // meanmenu min Style
    wp_enqueue_style( 'meanmenu-min-style', get_theme_file_uri( '/assets/css/meanmenu.min.css' ), array(), '2.0.7' );

    // odometer Style
    wp_enqueue_style( 'odometer-style', get_theme_file_uri( '/assets/css/odometer.css' ), array(), $quanto_theme_ver );

    // swiper bundle min Style
    wp_enqueue_style( 'swiper-bundle-min-style', get_theme_file_uri( '/assets/css/swiper-bundle.min.css' ), array(), '7.0.8' );

    // Core Style
    wp_enqueue_style( 'quanto-core-style', get_theme_file_uri( '/assets/css/core.css' ), array(), '1.0' );

    // quanto app style
    wp_enqueue_style( 'quanto-main-style', get_theme_file_uri('/assets/css/style.css') ,array(), $quanto_theme_ver );
    
    // Blog styling: ONLY on blog posts / archives / search
    if ( is_singular( 'post' ) || is_home() || is_archive() || is_search() ) {
        wp_enqueue_style( 'quanto-blog-style', get_theme_file_uri('/assets/css/blog-default.css') ,array(), $quanto_theme_ver );
    }
    
    // CMR News Style - register so news/media components enqueue it when needed
    wp_register_style( 'cmr-news-style', get_theme_file_uri('/assets/css/cmr-news.css') ,array(), $quanto_theme_ver );
    
    // CMR Common Modal Styles - enqueue everywhere (loaded async via style_loader_tag) so popups stay hidden & styled
    wp_register_style( 'cmr-modal-style', get_theme_file_uri('/assets/css/cmr-modal.css'), array(), $quanto_theme_ver );
    wp_enqueue_style( 'cmr-modal-style' );

    if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
        wp_enqueue_style( 'cmr-checkout-block', get_theme_file_uri('/assets/css/cmr-checkout-block.css') ,array(), $quanto_theme_ver );
    }
    wp_register_style( 'cmr-latest-insights', get_theme_file_uri('/assets/css/cmr-latest-insights.css'), array(), $quanto_theme_ver );

    // Industry intelligence CSS: ONLY on industry pages
    wp_register_style( 'cmr-industry-intelligence', get_theme_file_uri('/assets/css/cmr-industry-intelligence.css'), array(), $quanto_theme_ver );
    if ( is_page( 'industry-intelligence' ) || is_page_template( 'template-industry.php' ) ) {
        wp_enqueue_style( 'cmr-industry-intelligence' );
    }

    wp_register_style( 'cmr-explore-sectors', get_theme_file_uri('/assets/css/cmr-explore-sectors.css'), array(), $quanto_theme_ver );
    wp_register_style( 'cmr-stay-updated', get_theme_file_uri('/assets/css/cmr-stay-updated.css'), array(), $quanto_theme_ver );

    // Enqueue homepage Elementor CSS ONLY where homepage Elementor sections are actually rendered
    // (Homepage and single blog posts via single.php tail sections).
    $needs_homepage_css = ( is_front_page() || is_home() || is_singular( 'post' ) );
    if ( $needs_homepage_css && class_exists( '\\Elementor\\Core\\Files\\CSS\\Post' ) ) {
        $homepage_id = get_option( 'page_on_front' );
        if ( ! $homepage_id ) {
            $homepage_id = 14; // Fallback
        }

        if ( function_exists( 'quanto_enqueue_elementor_post_assets' ) ) {
            quanto_enqueue_elementor_post_assets( $homepage_id );
        } else {
            $upload_dir = wp_upload_dir();
            if ( ! empty( $upload_dir['basedir'] ) ) {
                $css_path = trailingslashit( $upload_dir['basedir'] ) . 'elementor/css/';
                $css_url  = trailingslashit( $upload_dir['baseurl'] ) . 'elementor/css/';

                // 1. Enqueue active kit CSS
                $active_kit_id = get_option( 'elementor_active_kit' );
                if ( $active_kit_id ) {
                    $kit_file = 'post-' . $active_kit_id . '.css';
                    if ( file_exists( $css_path . $kit_file ) ) {
                        wp_enqueue_style( 'elementor-post-' . $active_kit_id, $css_url . $kit_file, array(), null );
                    }
                }

                // 2. Enqueue homepage post CSS
                $css_file = new \Elementor\Core\Files\CSS\Post( $homepage_id );
                $css_file->enqueue();

                $devices = array( 'desktop', 'laptop', 'tablet', 'mobile' );
                
                // base-*.css (responsive layout defaults)
                foreach ( $devices as $device ) {
                    $base_file = 'base-' . $device . '.css';
                    if ( file_exists( $css_path . $base_file ) ) {
                        wp_enqueue_style( 'base-' . $device, $css_url . $base_file, array(), null );
                    }
                }

                // local-[homepage_id]-frontend-*.css (homepage responsive overrides)
                foreach ( $devices as $device ) {
                    $local_file = 'local-' . $homepage_id . '-frontend-' . $device . '.css';
                    if ( file_exists( $css_path . $local_file ) ) {
                        wp_enqueue_style( 'local-' . $homepage_id . '-frontend-' . $device, $css_url . $local_file, array(), null );
                    }
                }
            }
        }
    }

    // Only enqueue Similar Reports page assets on single report/product pages
    if ( is_singular( array( 'product', 'cmr_media_release', 'cmr_quarterly' ) ) && function_exists( 'quanto_enqueue_elementor_post_assets' ) ) {
        $target_page = get_page_by_path( 'similar-reports-by-industry' );
        if ( ! $target_page ) {
            $target_page = get_page_by_path( 'test' );
        }
        if ( $target_page ) {
            quanto_enqueue_elementor_post_assets( $target_page->ID );
        }
    }
        
        // Aggressively force Elementor to load all core layout styles so the footer doesn't break
        if ( class_exists( '\Elementor\Plugin' ) ) {
            wp_enqueue_style( 'elementor-frontend' );
            wp_enqueue_style( 'elementor-icons' );
            wp_enqueue_style( 'e-flexbox' );
            wp_enqueue_style( 'e-container' );
            wp_enqueue_style( 'elementor-widget-heading' );
            wp_enqueue_style( 'elementor-widget-text-editor' );
            wp_enqueue_style( 'elementor-widget-icon-list' );
            wp_enqueue_style( 'elementor-widget-image' );
            wp_enqueue_style( 'elementor-widget-button' );
            wp_enqueue_style( 'elementor-widget-divider' );
            wp_enqueue_style( 'elementor-widget-spacer' );
        }

    // Load Js
    
    // Bootstrap
    wp_enqueue_script( 'bootstrap-bundle', get_theme_file_uri( '/assets/js/bootstrap.bundle.min.js' ), array( 'jquery' ), '5.3.3', true );

    // Animation & slider scripts hidden on frontend; only load in Admin / Elementor Editor
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        // jquery mixitup (avoid double load if already enqueued)
        if ( ! wp_script_is( 'mixitup', 'enqueued' ) ) {
            wp_enqueue_script( 'jquery-mixitup', get_theme_file_uri( '/assets/js/jquery.mixitup.min.js' ), array('jquery'), '2.1.11', true );
        }

        // swiper bundle
        wp_enqueue_script( 'swiper-bundle', get_theme_file_uri( '/assets/js/swiper-bundle.min.js' ), array('jquery'), '7.0.8', true );

        // Odometer JS
        wp_enqueue_script( 'odometer-min-script', get_theme_file_uri( '/assets/js/odometer.min.js' ), array( 'jquery' ), '0.4.8', true );
        wp_enqueue_script( 'viewport-jquery-script', get_theme_file_uri( '/assets/js/viewport.jquery.js' ), array('jquery'), $quanto_theme_ver, true );

        // gsap JS: only enqueue theme copy if mas-animation plugin has not loaded it
        if ( ! wp_script_is( 'gsap', 'enqueued' ) ) {
            wp_enqueue_script( 'gsap-script', get_theme_file_uri( '/assets/js/gsap.js' ), array( 'jquery' ), '3.11.4', true );
            wp_enqueue_script( 'gsap-scroll-smoother-script', get_theme_file_uri( '/assets/js/gsap-scroll-smoother.js' ), array( 'jquery' ), '3.11.4', true );
            wp_enqueue_script( 'gsap-scroll-to-plugin-script', get_theme_file_uri( '/assets/js/gsap-scroll-to-plugin.js' ), array( 'jquery' ), '3.11.4', true );
            wp_enqueue_script( 'gsap-scroll-trigger-script', get_theme_file_uri( '/assets/js/gsap-scroll-trigger.js' ), array( 'jquery' ), '3.11.4', true );
            wp_enqueue_script( 'gsap-split-text-script', get_theme_file_uri( '/assets/js/gsap-split-text.js' ), array( 'jquery' ), '3.11.2', true );
        }
    }

    // magnific popup (avoid double load if already enqueued)
    if ( ! wp_script_is( 'magnific-popup', 'enqueued' ) ) {
        wp_enqueue_script( 'magnific-popup', get_theme_file_uri( '/assets/js/jquery.magnific-popup.min.js' ), array('jquery'), '1.1.0', true );
    }

    // Meanmenu JS
    wp_enqueue_script( 'jquery-meanmenu', get_theme_file_uri( '/assets/js/jquery.meanmenu.min.js' ), array('jquery'), $quanto_theme_ver, true );

    // main script
    wp_enqueue_script( 'quanto-main-script', get_theme_file_uri( '/assets/js/main.js' ), array('jquery'), $quanto_theme_ver, true );
    
    // comment reply
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'quanto_essential_scripts', 99 );

/**
 * High-Priority Asset Optimization & Deduplication Hook
 * Removes duplicate GSAP/Animation scripts and unneeded WooCommerce assets on the Homepage
 */
add_action( 'wp_enqueue_scripts', 'quanto_optimize_homepage_performance', 999 );
function quanto_optimize_homepage_performance() {
    // 1. Deduplicate GSAP scripts if mas-animation plugin already loaded GSAP
    if ( wp_script_is( 'gsap', 'enqueued' ) ) {
        wp_dequeue_script( 'gsap-script' );
        wp_dequeue_script( 'gsap-scroll-smoother-script' );
        wp_dequeue_script( 'gsap-scroll-to-plugin-script' );
        wp_dequeue_script( 'gsap-scroll-trigger-script' );
        wp_dequeue_script( 'gsap-split-text-script' );
    }
    if ( wp_script_is( 'mixitup', 'enqueued' ) ) {
        wp_dequeue_script( 'jquery-mixitup' );
    }

    // 2. Conditional WooCommerce asset loading: On pages that are not WooCommerce core/product pages, dequeue heavy default WooCommerce CSS & scripts
    $is_wc_page = function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_singular( 'product' ) );
    if ( ! $is_wc_page && class_exists( 'WooCommerce' ) ) {
        wp_dequeue_style( 'woocommerce-general' );
        wp_dequeue_style( 'woocommerce-layout' );
        wp_dequeue_style( 'woocommerce-smallscreen' );
        wp_dequeue_style( 'woocommerce_frontend_styles' );
        wp_dequeue_style( 'wc-blocks-style' );
        wp_dequeue_script( 'wc-add-to-cart' );
        wp_dequeue_script( 'zoom' );
        wp_dequeue_script( 'flexslider' );
        wp_dequeue_script( 'photoswipe' );
        wp_dequeue_script( 'photoswipe-ui-default' );
    }

    // 2a. Dequeue unneeded media & industry stylesheets on static pages (like About Us)
    if ( ! is_singular( 'post' ) && ! is_page_template( 'template-news.php' ) && ! is_category() ) {
        wp_dequeue_style( 'cmr-industry-intelligence' );
        wp_dequeue_style( 'mediaelement' );
        wp_dequeue_style( 'wp-mediaelement' );
    }

    // 2b. Dequeue Gutenberg block library CSS if page does not contain Gutenberg blocks
    global $post;
    if ( ! is_admin() && ( ! is_singular() || ( isset( $post->post_content ) && ! has_blocks( $post->post_content ) ) ) ) {
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'wc-blocks-style' );
    }

    // 3. Conditional Cart/Checkout Optimization: Dequeue unused news, animations, & popup assets on Cart & Checkout
    if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
        wp_dequeue_style( 'cmr-news-style' );
        wp_dequeue_style( 'cmr-industry-intelligence' );
        wp_dequeue_style( 'odometer-style' );
        wp_dequeue_style( 'magnific-popup-style' );
        wp_dequeue_script( 'odometer-min-script' );
        wp_dequeue_script( 'jquery-mixitup' );
        wp_dequeue_script( 'magnific-popup' );
        wp_dequeue_script( 'gsap-scroll-smoother-script' );
        wp_dequeue_script( 'scroll-smoother' );
    }

    // 4. Global & Homepage frontend asset optimization
    if ( ! is_admin() && ! quanto_is_elementor_edit() ) {
        $is_cmr_home = quanto_is_cmr_home();
        $is_woo_page = quanto_is_woocommerce_context();

        // Dequeue unneeded third-party trackers & attribution across frontend pages
        wp_dequeue_script( 'reddit_tracking' );
        wp_dequeue_script( 'snapchat_tracking' );
        wp_dequeue_script( 'reddit-for-woocommerce-tracking' );
        wp_dequeue_script( 'snapchat-for-woocommerce-tracking' );
        wp_dequeue_script( 'jp-tracks' );
        wp_dequeue_script( 'jp-tracks-functions' );

        // Dequeue WooCommerce scripts & block styles on non-WooCommerce pages (e.g. home, /cmr-news/, /automotive/)
        if ( ! $is_woo_page ) {
            wp_dequeue_script( 'woocommerce' );
            wp_dequeue_script( 'wc-jquery-blockui' );
            wp_dequeue_script( 'wc-js-cookie' );
            wp_dequeue_script( 'wc-add-to-cart' );
            wp_dequeue_script( 'wc-order-attribution' );
            wp_dequeue_script( 'sourcebuster-js' );
            wp_dequeue_script( 'woocommerce-analytics' );
            wp_dequeue_script( 'woocommerce-analytics-client' );
            wp_dequeue_style( 'wc-blocks-style' );
            wp_dequeue_style( 'wc-blocks-packages-style' );

            // Easy Login WooCommerce assets only needed on account/cart/checkout
            wp_dequeue_script( 'xoo-aff-js' );
            wp_dequeue_script( 'xoo-el-js' );
            wp_dequeue_style( 'xoo-aff-style' );
            wp_dequeue_style( 'xoo-aff-font-awesome5' );
            wp_dequeue_style( 'xoo-el-style' );
        }

        // Dequeue unused AnimeJS & redundant starter animation bloat
        wp_dequeue_script( 'animejs-main' );
        wp_dequeue_script( 'animejs-scrollmagic' );
        wp_dequeue_script( 'animejs-data-attr-helper' );
        wp_dequeue_script( 'animejs-helper' );
        wp_dequeue_script( 'quanto-slick-animation' );
        wp_dequeue_script( 'quanto-hello-animai' );
        wp_dequeue_style( 'quanto-animate' );
        wp_dequeue_script( 'aae-starter-animations' );
        wp_dequeue_style( 'aae-starter-animations' );
        wp_dequeue_script( 'wcf--slider' );

        // Dequeue unneeded ElementsKit Lite assets (~300 KB CSS + ~60 KB JS)
        wp_dequeue_style( 'ekit-widget-common' );
        wp_dequeue_style( 'ekit-nav-menu' );
        wp_dequeue_style( 'ekit-header-search' );
        wp_dequeue_style( 'ekit-header-offcanvas' );
        wp_dequeue_style( 'ekit-header-info' );
        wp_dequeue_style( 'elementor-icons-ekiticons' );
        wp_dequeue_style( 'magnific-popup' );
        wp_dequeue_script( 'ekit-core' );
        wp_dequeue_script( 'ekit-nav-menu' );
        wp_dequeue_script( 'ekit-menu' );
        wp_dequeue_script( 'ekit-header-search' );
        wp_dequeue_script( 'ekit-header-offcanvas' );
        wp_dequeue_script( 'magnific-popup' );

        // Dequeue TablePress CSS unless current post uses a TablePress shortcode
        global $post;
        if ( ! isset( $post->post_content ) || strpos( $post->post_content, '[table' ) === false ) {
            wp_dequeue_style( 'tablepress-default' );
        }

        // Dequeue classic theme fallback & Jetpack form CSS & duplicate icon pack
        wp_dequeue_style( 'jetpack-forms-layout' );
        wp_dequeue_style( 'classic-theme-styles' );
        wp_dequeue_style( 'elementor-icons-shared-0' );
    }
}

// Print styles hook to ensure late-registered block styles & ekiticons are dequeued
add_action( 'wp_print_styles', function() {
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        return;
    }
    $is_woo_page = function_exists( 'quanto_is_woocommerce_context' ) && quanto_is_woocommerce_context();
    wp_dequeue_style( 'elementor-icons-ekiticons' );
    wp_dequeue_style( 'quanto-animate' );
    wp_dequeue_style( 'aae-starter-animations' );
    wp_dequeue_style( 'classic-theme-styles' );
    wp_dequeue_style( 'ekit-widget-common' );
    wp_dequeue_style( 'ekit-nav-menu' );
    wp_dequeue_style( 'ekit-header-search' );
    wp_dequeue_style( 'ekit-header-offcanvas' );
    wp_dequeue_style( 'ekit-header-info' );
    if ( ! $is_woo_page ) {
        wp_dequeue_style( 'wc-blocks-style' );
        wp_dequeue_style( 'wc-blocks-packages-style' );
    }
    global $post;
    if ( ! isset( $post->post_content ) || strpos( $post->post_content, '[table' ) === false ) {
        wp_dequeue_style( 'tablepress-default' );
    }
}, 99999 );

// Strip unneeded CSS directly from HTML output and load non-critical/icon/below-the-fold CSS asynchronously
add_filter( 'style_loader_tag', function( $html, $handle, $href, $media ) {
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        return $html;
    }

    $is_cmr_home = function_exists( 'quanto_is_cmr_home' ) ? quanto_is_cmr_home() : ( is_front_page() || is_home() );
    $is_woo_page = function_exists( 'quanto_is_woocommerce_context' ) && quanto_is_woocommerce_context();

    // 1. Strip globally unneeded styles from output
    $global_blocked = array(
        'elementor-icons-ekiticons',
        'ekit-widget-common',
        'ekit-nav-menu',
        'ekit-header-search',
        'ekit-header-offcanvas',
        'ekit-header-info',
        'quanto-animate',
        'aae-starter-animations',
        'classic-theme-styles',
    );
    if ( ! $is_woo_page ) {
        $global_blocked = array_merge( $global_blocked, array(
            'wc-blocks-style',
            'wc-blocks-packages-style',
            'xoo-aff-style',
            'xoo-aff-font-awesome5',
            'xoo-el-style',
        ) );
    }
    if ( $is_cmr_home ) {
        $global_blocked = array_merge( $global_blocked, array(
            'swiper-bundle',
            'quanto-blog-style',
            'tablepress-default',
            'cmr-sticky-nav-css',
            'wcf--addons',
            'mas-animation-ex',
        ) );
    }

    $is_blocked_src = is_string( $html ) && (
        strpos( $html, 'ekiticons.css' ) !== false ||
        strpos( $html, 'elementskit-lite/' ) !== false ||
        strpos( $html, 'animate.css' ) !== false ||
        strpos( $html, 'swiper' ) !== false ||
        ( ! $is_woo_page && ( strpos( $html, 'wc-blocks.css' ) !== false || strpos( $html, 'xoo-aff' ) !== false || strpos( $html, 'xoo-el' ) !== false ) ) ||
        ( $is_cmr_home && ( strpos( $html, 'cmr-sticky-nav.css' ) !== false || strpos( $html, 'wcf-addons.min.css' ) !== false || strpos( $html, 'mas-animation.css' ) !== false ) )
    );

    if ( in_array( $handle, $global_blocked, true ) || $is_blocked_src ) {
        return '';
    }

    // 2. Icon fonts, popups, animations, & below-the-fold stylesheets: load asynchronously to eliminate render-blocking across all pages
    $async_handles = array(
        'cmr-live-css',
        'cmr-testimonials-css',
        'cmr-news-style',
        'cmr-media-coverage-style',
        'fontawesome-style',
        'remixicon-style',
        'remixicon',
        'elementor-icons-remix-icons',
        'elementor-icons-shared-0',
        'elementor-icons',
        'cmr-latest-insights',
        'odometer-style',
        'meanmenu-min-style',
        'cmr-modal-style',
        'cmr-sticky-nav-css',
        'cmr-mobile-menu-css',
        'e-animation-fadeIn',
        'e-popup',
        'wcf--addons',
        'mas-animation-ex',
        'tablepress-default',
        'contact-form-7',
        'quanto-helping-style',
        'quanto-widget-style',
        'quanto-mehdi-css',
        'aae-a-testimonial',
    );
    $is_async = in_array( $handle, $async_handles, true ) || (
        is_string( $href ) && (
            strpos( $href, 'remix-icon' ) !== false ||
            strpos( $href, 'remixicon' ) !== false
        )
    );

    // Industry Intelligence page-only CSS optimizations (do not affect other templates)
    // Keep bootstrap-style, quanto-main-style, quanto-core-style, quanto-style sync so above-the-fold CLS stays 0
    if ( is_page( 'industry-intelligence' ) ) {
        $ii_async_handles = array(
            'widget-woocommerce-products',
            'elementor-widget-woocommerce-products',
            'widget-icon-list',
            'elementor-widget-icon-list',
            'widget-spacer',
            'elementor-widget-spacer',
            'widget-divider',
            'elementor-widget-divider',
            'widget-image',
            'elementor-widget-image',
            'cmr-industry-intelligence',
            'quanto-fonts',
            'elementor-post-8920',
            'elementor-post-52927',
            'elementor-post-23190',
            'elementor-post-23198',
            'elementor-post-23165',
            'elementor-post-7637',
        );
        if ( in_array( $handle, $ii_async_handles, true ) || (
            is_string( $href ) && (
                strpos( $href, 'widget-woocommerce-products' ) !== false ||
                strpos( $href, 'widget-icon-list' ) !== false ||
                strpos( $href, 'widget-spacer' ) !== false ||
                strpos( $href, 'widget-divider' ) !== false ||
                strpos( $href, 'widget-image' ) !== false ||
                strpos( $href, 'cmr-industry-intelligence.css' ) !== false ||
                strpos( $href, 'instrument-sans.css' ) !== false ||
                strpos( $href, 'post-8920.css' ) !== false ||
                strpos( $href, 'post-52927.css' ) !== false ||
                strpos( $href, 'post-23190.css' ) !== false ||
                strpos( $href, 'post-23198.css' ) !== false ||
                strpos( $href, 'post-23165.css' ) !== false ||
                strpos( $href, 'post-7637.css' ) !== false
            )
        ) ) {
            $is_async = true;
        }
    }

    if ( $is_async ) {
        $async_tag = str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html );
        if ( $async_tag === $html ) {
            $async_tag = str_replace( 'media="all"', 'media="print" onload="this.media=\'all\'"', $html );
        }
        if ( $async_tag === $html ) {
            $async_tag = str_replace( '/>', ' media="print" onload="this.media=\'all\'" />', $html );
        }
        return $async_tag . "\n";
    }

    // Scope mobile/tablet Elementor CSS ONLY on Industry Intelligence page
    // Note: *-desktop.css is Elementor's base stylesheet for ALL screen sizes (mobile-inclusive), so keep it media="all"
    if ( is_page( 'industry-intelligence' ) && is_string( $href ) ) {
        if ( strpos( $href, '-mobile.css' ) !== false ) {
            return str_replace( array( "media='all'", 'media="all"' ), 'media="(max-width: 767px)"', $html );
        }
        if ( strpos( $href, '-tablet.css' ) !== false ) {
            return str_replace( array( "media='all'", 'media="all"' ), 'media="(max-width: 1024px)"', $html );
        }
    }

    return $html;
}, 99999, 4 );

add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        return $tag;
    }
    if ( is_string( $tag ) && ( strpos( $tag, 'slick-animation.js' ) !== false || strpos( $tag, 'hello-animai.js' ) !== false || strpos( $tag, 'starter-animations.js' ) !== false || strpos( $tag, 'animejs' ) !== false ) ) {
        return '';
    }
    // Hide/disable animation & slider JS across all frontend pages (Admin & Elementor editor bypass above)
    $blocked_anim_handles = array(
        'gsap', 'gsap-script',
        'scrollSmoother', 'gsap-scroll-smoother-script', 'scroll-smoother',
        'scrollTo', 'gsap-scroll-to-plugin-script',
        'scrollTrigger', 'gsap-scroll-trigger-script',
        'split-text', 'gsap-split-text-script',
        'mixitup', 'jquery-mixitup',
        'mas-animation',
        'wcf--addons', 'wcf--slider',
        'odometer-min-script', 'viewport-jquery-script',
        'swiper-bundle', 'swiper',
        'quanto-addon-script',
    );
    if ( in_array( $handle, $blocked_anim_handles, true ) ) {
        return '';
    }
    if ( is_string( $src ) && (
        strpos( $src, '/mas-animation/' ) !== false ||
        strpos( $src, '/animation-addons-for-elementor/' ) !== false ||
        strpos( $src, 'odometer.min.js' ) !== false ||
        strpos( $src, 'viewport.jquery.js' ) !== false ||
        strpos( $src, 'swiper-bundle.min.js' ) !== false ||
        strpos( $src, 'swiper.min.js' ) !== false ||
        strpos( $src, 'quanto-addon.js' ) !== false
    ) ) {
        return '';
    }
    return $tag;
}, 99999, 3 );

// Block hidden dead HTML widget 3eb1d96 & add accessible aria-labels to slider arrows
add_filter( 'elementor/widget/render_content', function( $content, $widget ) {
    if ( is_object( $widget ) && method_exists( $widget, 'get_id' ) && $widget->get_id() === '3eb1d96' ) {
        return '';
    }
    if ( is_string( $content ) && strpos( $content, 'wcf-arrow' ) !== false ) {
        $content = preg_replace(
            '/(<div\b[^>]*class="[^"]*\bwcf-arrow-prev\b[^"]*"(?![^>]*\baria-label=))/i',
            '$1 aria-label="Previous slide"',
            $content
        );
        $content = preg_replace(
            '/(<div\b[^>]*class="[^"]*\bwcf-arrow-next\b[^"]*"(?![^>]*\baria-label=))/i',
            '$1 aria-label="Next slide"',
            $content
        );
    }
    // Add accessible aria-label to mobile hamburger toggle buttons
    if ( is_string( $content ) && ( strpos( $content, 'menuBar-toggle' ) !== false || strpos( $content, 'quanto-menu-toggle' ) !== false ) ) {
        $content = preg_replace(
            '/(<button\b[^>]*class=["\'][^"\']*\b(?:menuBar-toggle|quanto-menu-toggle)\b[^"\']*["\'](?![^>]*\baria-label=))/i',
            '$1 aria-label="Toggle Mobile Menu"',
            $content
        );
    }
    // Unwrap accidental nested <a> inside Elementor atomic paragraph links (e.g. footer Enterprise/SMB/Channel Connect)
    if ( is_string( $content ) && ( strpos( $content, 'e-paragraph-link-base' ) !== false || strpos( $content, 'fotter' ) !== false ) ) {
        if ( function_exists( 'quanto_fix_accessible_links' ) ) {
            $content = quanto_fix_accessible_links( $content );
        } else {
            $content = preg_replace_callback(
                '/(<a\b[^>]*class=["\'][^"\']*\be-paragraph-link-base\b[^"\']*["\'][^>]*>)((?:(?!<\/a>)[\s\S])*?)<a\b[^>]*>(.*?)<\/a>((?:(?!<\/a>)[\s\S])*?)(<\/a>)/i',
                function( $m ) {
                    $outer_a   = $m[1];
                    $before    = $m[2];
                    $inner_txt = trim( strip_tags( $m[3] ) );
                    $after     = preg_replace( '/<br\s*\/?>\s*$/i', '', $m[4] );
                    $closing_a = $m[5];
                    $label     = $inner_txt;
                    if ( empty( $label ) && preg_match( '/href=["\']([^"\']+)["\']/i', $outer_a, $hm ) ) {
                        $path = trim( parse_url( $hm[1], PHP_URL_PATH ) ?: '', '/' );
                        $slug = end( explode( '/', $path ) );
                        $label = ucwords( str_replace( array( '-', '_' ), ' ', $slug ) );
                    }
                    if ( ! empty( $label ) && ! preg_match( '/\baria-label\s*=/i', $outer_a ) ) {
                        $outer_a = preg_replace( '/<a\b/i', '<a aria-label="' . esc_attr( $label ) . '"', $outer_a, 1 );
                    }
                    return $outer_a . $before . ( ! empty( $inner_txt ) ? $inner_txt : $label ) . $after . $closing_a;
                },
                $content
            );
        }
    }
    return $content;
}, 10, 2 );

/**
 * Optimize image delivery for Lighthouse 100% score (Est savings ~511 KiB)
 * - Serves properly sized responsive images for Leadership hero (saves 264 KiB)
 * - Downsizes oversized partner logos to 150x150 thumbnails (saves 60 KiB)
 * - Enforces lazy loading on below-fold team cards, fixes oversized sizes attribute (saves 170+ KiB)
 * - Optimizes Mask group PNG thumbnail (saves 5 KiB)
 */
function quanto_optimize_image_delivery( $content ) {
    if ( ! is_string( $content ) || empty( $content ) ) {
        return $content;
    }

    // 1. Leadership & About-Us hero images: replace 2560px uncompressed master with responsive 1320px / srcset
    if ( strpos( $content, 'Leadership.jpg' ) !== false ) {
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/10\/Leadership\.jpg(?:-scaled)?\.jpeg["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $upload_dir  = wp_upload_dir();
                $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
                $img_base    = $base_upload . '/2026/10/Leadership.jpg';

                $srcset = esc_url( $img_base . '-600x257.jpeg' ) . ' 600w, '
                        . esc_url( $img_base . '-768x329.jpeg' ) . ' 768w, '
                        . esc_url( $img_base . '-1024x439.jpeg' ) . ' 1024w, '
                        . esc_url( $img_base . '-1320x565.jpeg' ) . ' 1320w, '
                        . esc_url( $img_base . '-1536x658.jpeg' ) . ' 1536w, '
                        . esc_url( $img_base . '-2048x877.jpeg' ) . ' 2048w';

                $sizes = '(max-width: 768px) 100vw, (max-width: 1320px) 100vw, 1280px';
                $default_src = esc_url( $img_base . '-1320x565.jpeg' );

                // Replace src with properly sized 1320x565 image (125 KB instead of 348 KB)
                $tag = preg_replace( '/src=["\'][^"\']+["\']/i', 'src="' . $default_src . '"', $tag );
                // Add or replace srcset
                if ( preg_match( '/srcset=["\'][^"\']+["\']/i', $tag ) ) {
                    $tag = preg_replace( '/srcset=["\'][^"\']+["\']/i', 'srcset="' . $srcset . '"', $tag );
                } else {
                    $tag = str_replace( '<img ', '<img srcset="' . $srcset . '" ', $tag );
                }
                // Add or replace sizes
                if ( preg_match( '/sizes=["\'][^"\']+["\']/i', $tag ) ) {
                    $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="' . $sizes . '"', $tag );
                } else {
                    $tag = str_replace( '<img ', '<img sizes="' . $sizes . '" ', $tag );
                }
                // Add dimensions
                if ( ! preg_match( '/\bwidth=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img width="1256" height="538" ', $tag );
                }
                return $tag;
            },
            $content
        );
    }

    if ( strpos( $content, 'About-Us.jpg' ) !== false ) {
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/10\/About-Us\.jpg(?:-scaled)?\.jpeg["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $upload_dir  = wp_upload_dir();
                $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
                $img_base    = $base_upload . '/2026/10/About-Us.jpg';

                $default_src = esc_url( $img_base . '-1320x737.jpeg' );
                // Use 390px for mobile so browser picks the lightweight 600x335 thumbnail (13 KiB) instead of 768px (saves 25.2 KiB)
                $sizes = '(max-width: 767px) 390px, (max-width: 1320px) 100vw, 1280px';

                $tag = preg_replace( '/src=["\'][^"\']+["\']/i', 'src="' . $default_src . '"', $tag );
                $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="' . $sizes . '"', $tag );
                return $tag;
            },
            $content
        );
    }

    // 2. About Us overview images: image-1, image-2, image-3 (saves ~117.7 KiB)
    if ( strpos( $content, 'image-1' ) !== false || strpos( $content, 'image-2' ) !== false || strpos( $content, 'image-3' ) !== false ) {
        // Fix image-1
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/10\/image-1[^"\']*["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $tag = str_replace( 'fetchpriority="high"', '', $tag );
                if ( ! preg_match( '/\bloading=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img loading="lazy" decoding="async" ', $tag );
                }
                $tag = preg_replace( '/src=["\'][^"\']+["\']/i', 'src="https://qai8358l95-staging.onrocket.site/wp-content/uploads/2026/10/image-1-600x669.jpg"', $tag );
                $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="(max-width: 767px) 270px, (max-width: 1024px) 450px, 600px"', $tag );
                return $tag;
            },
            $content
        );

        // Fix image-2
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/10\/image-2[^"\']*["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                if ( ! preg_match( '/\bloading=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img loading="lazy" decoding="async" ', $tag );
                }
                $tag = preg_replace( '/src=["\'][^"\']+["\']/i', 'src="https://qai8358l95-staging.onrocket.site/wp-content/uploads/2026/10/image-2-249x300.jpg"', $tag );
                $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="(max-width: 767px) 150px, (max-width: 1024px) 300px, 450px"', $tag );
                return $tag;
            },
            $content
        );

        // Fix image-3
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/10\/image-3[^"\']*["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                if ( ! preg_match( '/\bloading=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img loading="lazy" decoding="async" ', $tag );
                }
                $tag = preg_replace( '/src=["\'][^"\']+["\']/i', 'src="https://qai8358l95-staging.onrocket.site/wp-content/uploads/2026/10/image-3-300x278.jpg"', $tag );
                $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="(max-width: 767px) 150px, (max-width: 1024px) 300px, 450px"', $tag );
                return $tag;
            },
            $content
        );
    }

    // 2. Partner/Client logos (cisco-1, aujas-1, colortokens-1, amd-1) - replace 300x300 with 150x150 thumbnail
    if ( strpos( $content, 'cisco-1.jpg' ) !== false || strpos( $content, 'aujas-1.jpg' ) !== false || strpos( $content, 'colortokens-1.jpg' ) !== false || strpos( $content, 'amd-1.jpg' ) !== false ) {
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\']([^"\']*\/uploads\/2026\/07\/(cisco-1|aujas-1|colortokens-1|amd-1))\.jpg["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $thumb_url = $m[2] . '-150x150.jpg';
                $tag = str_replace( $m[2] . '.jpg', $thumb_url, $tag );
                if ( ! preg_match( '/\bwidth=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img width="96" height="96" loading="lazy" decoding="async" ', $tag );
                }
                return $tag;
            },
            $content
        );
    }

    // 3. Mask group png thumbnail
    if ( strpos( $content, 'Mask-group-150x150.png' ) !== false ) {
        $content = str_replace( 'Mask-group-150x150.png', 'Mask-group-100x100.png', $content );
    }

    // 4. Team member boxes (quanto-team-box & standalone image widgets): remove below-fold fetchpriority="high", fix duplicate images, enforce loading="lazy"
    if ( strpos( $content, 'Profile-Pictures' ) !== false || strpos( $content, 'quanto-team-box' ) !== false || strpos( $content, 'team-thumb' ) !== false ) {
        // First handle team figure containers if present
        $content = preg_replace_callback(
            '/<figure\b[^>]*class=["\'][^"\']*\bteam-thumb\b[^"\']*["\'][^>]*>([\s\S]*?)<\/figure>/i',
            function( $m ) {
                $inner = $m[1];
                $inner = str_replace( 'fetchpriority="high"', 'loading="lazy" decoding="async"', $inner );
                if ( ! preg_match( '/\bloading=/i', $inner ) ) {
                    $inner = preg_replace( '/<img\b/i', '<img loading="lazy" decoding="async" ', $inner );
                }
                $inner = preg_replace(
                    '/sizes=["\'][^"\']*\(max-width:\s*767px\)[^"\']*["\']/i',
                    'sizes="(max-width: 767px) 225px, (max-width: 1024px) 280px, 340px"',
                    $inner
                );
                $inner = preg_replace_callback(
                    '/src=["\']([^"\']*\/Profile-Pictures_\d+)\.jpg\.jpeg["\']/i',
                    function( $sm ) {
                        return 'src="' . $sm[1] . '.jpg-600x800.jpeg"';
                    },
                    $inner
                );
                return '<figure class="team-thumb">' . $inner . '</figure>';
            },
            $content
        );

        // Also handle any Profile-Pictures img tags (like in About Us Elementor widgets) to save ~43.6 KiB
        $content = preg_replace_callback(
            '/<img\b([^>]*src=["\'][^"\']*\/uploads\/2026\/06\/Profile-Pictures_\d+[^"\']*["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $tag = str_replace( 'fetchpriority="high"', '', $tag );
                if ( ! preg_match( '/\bloading=/i', $tag ) ) {
                    $tag = str_replace( '<img ', '<img loading="lazy" decoding="async" ', $tag );
                }
                // When sizes is 225px, mobile DPR 1x loads 225x300 thumbnail instead of 600x800
                $sizes = '(max-width: 767px) 225px, (max-width: 1024px) 280px, 340px';
                if ( preg_match( '/sizes=["\'][^"\']+["\']/i', $tag ) ) {
                    $tag = preg_replace( '/sizes=["\'][^"\']+["\']/i', 'sizes="' . $sizes . '"', $tag );
                }
                return $tag;
            },
            $content
        );
    }

    // 5. Featured Video / Insight poster image (LCP element on industry-intelligence)
    if ( strpos( $content, 'cmr-fvi-poster-img' ) !== false ) {
        $content = preg_replace_callback(
            '/<img\b([^>]*\bclass=["\'][^"\']*\bcmr-fvi-poster-img\b[^"\']*["\'][^>]*)>/i',
            function( $m ) {
                $tag = $m[0];
                $tag = str_replace( 'loading="lazy"', '', $tag );
                if ( strpos( $tag, 'fetchpriority' ) === false ) {
                    $tag = str_replace( '<img ', '<img fetchpriority="high" ', $tag );
                }
                if ( strpos( $tag, 'decoding' ) === false ) {
                    $tag = str_replace( '<img ', '<img decoding="async" ', $tag );
                }
                return $tag;
            },
            $content
        );
    }

    return $content;
}
add_filter( 'elementor/widget/render_content', 'quanto_optimize_image_delivery', 50 );
add_filter( 'the_content', 'quanto_optimize_image_delivery', 50 );

/**
 * Exclude footer from WP Rocket Lazy Render (content-visibility: auto) so negative-margin card overlap renders identically for logged-out users
 */
add_filter( 'rocket_lrc_exclusions', function( $exclusions ) {
    if ( ! is_array( $exclusions ) ) {
        $exclusions = array();
    }
    $exclusions[] = 'class="footer"';
    $exclusions[] = 'e-ba501f5-d6b8384';
    return $exclusions;
} );

/**
 * Global Main Landmark Enforcer (Lighthouse Accessibility 100%)
 * Semantically wraps primary content between header and footer with <main id="primary" role="main">
 */
add_action( 'quanto_before_content', function() {
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        return;
    }
    echo '<main id="primary" class="site-main" role="main">' . "\n";
}, 99 );

add_action( 'quanto_footer_content', function() {
    if ( is_admin() || ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        return;
    }
    echo "\n" . '</main>' . "\n";
}, 1 );

/**
 * Preload primary web font and hero image for instant LCP rendering
 */
add_action( 'wp_head', 'quanto_preload_critical_assets', 1 );
function quanto_preload_critical_assets() {
    // Critical zero-FOUC popup/modal hide rules so Elementor & login popups never flash/overlap during page load
    if ( ! is_admin() && ! ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) {
        echo '<style id="cmr-critical-modal-hide">main#primary{display:block;width:100%;outline:none;}footer.footer[data-wpr-lazyrender]{content-visibility:visible !important;contain:none !important;}.elementor-location-popup:not(.dialog-widget-content *):not(.dialog-message *),.elementor-popup-modal[style*="display: none"],.elementor-popup-modal[style*="display:none"],.dialog-widget[style*="display: none"],.dialog-widget[style*="display:none"],.xoo-el-container.xoo-el-style-popup:not(.xoo-el-popup-active),.xoo-el-popup-notice:not(.xoo-el-notice-active),#cmr-review-modal-overlay:not(.cmr-open),#cmr-review-modal:not(.cmr-open),.cmr-vmodal-overlay:not(.active):not(.cmr-open){display:none !important;visibility:hidden !important;opacity:0 !important;pointer-events:none !important;}@media only screen and (min-width:1350px){body .e-con{--container-max-width:1604px !important;}body .elementor-section.elementor-section-boxed>.elementor-container{max-width:1604px !important;}}@media only screen and (min-width:1025px){body.single-teams .elementor-22573 .elementor-element-813b1be,body.single-teams .cmr-team-sticky-col{width:340px !important;max-width:340px !important;flex:0 0 340px !important;}}body.single-teams .elementor-image img,body.single-team .elementor-image img,body.single-quanto_team .elementor-image img,body.single-teams .elementor-widget-image img,body.single-team .elementor-widget-image img,body.single-quanto_team .elementor-widget-image img,body.single-teams .cmr-team-sticky-col img,body.single-team .cmr-team-sticky-col img,body.single-quanto_team .cmr-team-sticky-col img{width:100% !important;height:auto !important;transform:none !important;transition:none !important;}</style>' . "\n";
    }
    $font_url = get_theme_file_uri( '/assets/fonts/instrument-sans/instrument-sans-latin-normal.woff2' );
    echo '<link rel="preload" href="' . esc_url( $font_url ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    if ( is_page( 'industry-intelligence' ) ) {
        echo '<style id="cmr-ii-critical-font">@font-face{font-family:\'Instrument Sans\';font-style:normal;font-weight:400 700;font-stretch:100%;font-display:swap;src:url(\'' . esc_url( $font_url ) . '\') format(\'woff2\');}</style>' . "\n";
    }
    if ( is_front_page() || is_home() ) {
        $upload_dir  = wp_upload_dir();
        $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
        $mobile_img  = $base_upload . '/2026/10/CMR-Lead-Slider-1.jpg-2-768x432.jpeg';
        $desktop_img = $base_upload . '/2026/10/CMR-Lead-Slider-1.jpg-2.jpeg';
        echo '<link rel="preload" as="image" href="' . esc_url( $mobile_img ) . '" media="(max-width: 768px)" fetchpriority="high">' . "\n";
        echo '<link rel="preload" as="image" href="' . esc_url( $desktop_img ) . '" media="(min-width: 769px)" fetchpriority="high">' . "\n";
    } elseif ( is_page( 'leadership' ) ) {
        $upload_dir  = wp_upload_dir();
        $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
        $mobile_img  = $base_upload . '/2026/10/Leadership.jpg-768x329.jpeg';
        $desktop_img = $base_upload . '/2026/10/Leadership.jpg-1320x565.jpeg';
        echo '<link rel="preload" as="image" href="' . esc_url( $mobile_img ) . '" media="(max-width: 768px)" fetchpriority="high">' . "\n";
        echo '<link rel="preload" as="image" href="' . esc_url( $desktop_img ) . '" media="(min-width: 769px)" fetchpriority="high">' . "\n";
    } elseif ( is_page( 'about-us' ) ) {
        $upload_dir  = wp_upload_dir();
        $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
        $mobile_img  = $base_upload . '/2026/10/About-Us.jpg-600x335.jpeg';
        $desktop_img = $base_upload . '/2026/10/About-Us.jpg-1320x737.jpeg';
        echo '<link rel="preload" as="image" href="' . esc_url( $mobile_img ) . '" media="(max-width: 768px)" fetchpriority="high">' . "\n";
        echo '<link rel="preload" as="image" href="' . esc_url( $desktop_img ) . '" media="(min-width: 769px)" fetchpriority="high">' . "\n";
    } elseif ( is_page( 'industry-intelligence' ) ) {
        echo '<meta name="description" content="Discover actionable industry intelligence, market trends, and research-backed analysis driving strategic business decisions with CyberMedia Research (CMR).">' . "\n";
        $upload_dir  = wp_upload_dir();
        $base_upload = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : content_url( '/uploads' );
        $mob_url     = $base_upload . '/2026/09/Amid-Sharp-NAND-Price-768x384.jpg';
        $desk_url    = $base_upload . '/2026/09/Amid-Sharp-NAND-Price-1024x512.jpg';
        echo '<link rel="preload" as="image" href="' . esc_url( $mob_url ) . '" media="(max-width: 768px)" fetchpriority="high">' . "\n";
        echo '<link rel="preload" as="image" href="' . esc_url( $desk_url ) . '" media="(min-width: 769px)" fetchpriority="high">' . "\n";
    }
}

/**
 * Defer non-critical scripts for faster First Contentful Paint (FCP)
 */
add_filter( 'script_loader_tag', 'quanto_defer_non_critical_scripts', 10, 2 );
function quanto_defer_non_critical_scripts( $tag, $handle ) {
    // Do not defer in admin or Elementor editor
    if ( is_admin() || ( function_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance ) && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode() ) ) {
        return $tag;
    }

    $defer_handles = array(
        'cmr-cart-badge-sync',
        'swiper-bundle',
        'bootstrap-bundle',
        'quanto-main-script',
        'jquery-meanmenu',
        'wcf--addons',
        'wcf--addons-js',
        'aae-starter-animations',
        'aae-starter-animations-js',
        'odometer-min-script',
        'viewport-jquery-script',
        'cmr-news-script',
        'quanto-core',
        'quanto-addon',
        'quanto-addon-script',
        'quanto-ajax',
        'quanto-ajax-js',
        'magnific-popup',
        'gsap',
        'scrollSmoother',
        'scrollTo',
        'scrollTrigger',
        'split-text',
        'mixitup',
        'mas-animation',
        'mas-sticky-header',
        'pro-elements-handlers',
        'elementor-pro-frontend',
        'cmr-media-coverage-script',
        'google-recaptcha',
        'wpcf7-recaptcha',
        'contact-form-7',
        'swv',
        'wp-polyfill',
        'ekit-core',
        'ekit-nav-menu',
        'ekit-menu',
        'ekit-header-search',
        'ekit-header-offcanvas',
        'xoo-el-js',
        'xoo-aff-js',
    );

    if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, 'defer' ) ) {
        return str_replace( ' src', ' defer="defer" src', $tag );
    }

    return $tag;
}

/**
 * Add lazy loading and async decoding to images on homepage
 */
add_filter( 'wp_get_attachment_image_attributes', function( $attr, $attachment, $size ) {
    if ( ( is_front_page() || is_home() ) && ! is_admin() ) {
        if ( empty( $attr['loading'] ) && empty( $attr['fetchpriority'] ) ) {
            $attr['loading'] = 'lazy';
            $attr['decoding'] = 'async';
        }
    }
    return $attr;
}, 10, 3 );

// Remove jQuery Migrate on frontend to eliminate render-blocking JS request
add_action( 'wp_default_scripts', function( $scripts ) {
    if ( ! is_admin() && ! empty( $scripts->registered['jquery'] ) ) {
        $script = $scripts->registered['jquery'];
        if ( ! empty( $script->deps ) ) {
            $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
        }
    }
} );

// Runtime compatibility shims for jQuery, Media playback, and tracking pixels
add_action( 'wp_head', function() {
    ?>
    <script id="cmr-runtime-shims">
    (function() {
        // 1. Polyfill jQuery.fn.load for legacy plugins (quanto-addon.js)
        function setupJQueryLoad() {
            if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.load === 'function') {
                var _origLoad = window.jQuery.fn.load;
                window.jQuery.fn.load = function(data, callback) {
                    if (typeof data === 'function') {
                        return this.on('load', data);
                    }
                    return _origLoad.apply(this, arguments);
                };
            }
        }
        if (typeof jQuery !== 'undefined') {
            setupJQueryLoad();
        } else {
            var jqCheck = setInterval(function() {
                if (typeof jQuery !== 'undefined') {
                    clearInterval(jqCheck);
                    setupJQueryLoad();
                }
            }, 10);
            setTimeout(function() { clearInterval(jqCheck); }, 3000);
        }

        // 2. Catch harmless AbortError on video play/pause
        if (typeof HTMLMediaElement !== 'undefined' && HTMLMediaElement.prototype.play) {
            var _origPlay = HTMLMediaElement.prototype.play;
            HTMLMediaElement.prototype.play = function() {
                var res = _origPlay.apply(this, arguments);
                if (res && typeof res.catch === 'function') {
                    res.catch(function(err) {
                        if (err && err.name !== 'AbortError') {
                            console.warn(err);
                        }
                    });
                }
                return res;
            };
        }

        // 3. Stubs for uninitialized WooCommerce tracking scripts (Reddit, Snapchat)
        window.rdt = window.rdt || function() {};
        window.snaptr = window.snaptr || function() {};

        // 4. Safe fallback for legacy/orphan video slider scripts so classList never throws
        var dummyItem = { classList: { add: function(){}, remove: function(){}, toggle: function(){}, contains: function(){ return false; } }, pause: function(){}, play: function(){}, currentTime: 0, addEventListener: function(){} };
        window.videos = window.videos || new Proxy([], {
            get: function(t, p) { return dummyItem; }
        });
        window.dots = window.dots || new Proxy([], {
            get: function(t, p) { return dummyItem; }
        });

        <?php if ( ! is_admin() && ! ( function_exists( 'quanto_is_elementor_edit' ) && quanto_is_elementor_edit() ) ) : ?>
        // 5. Safe no-op stubs across frontend pages while animation/slider scripts are hidden
        if ( ! window.gsap ) {
            var _tl = { to: function(){ return _tl; }, from: function(){ return _tl; }, fromTo: function(){ return _tl; }, set: function(){ return _tl; }, add: function(){ return _tl; }, kill: function(){} };
            window.gsap = {
                registerPlugin: function(){}, config: function(){}, defaults: function(){},
                to: function(){ return _tl; }, from: function(){ return _tl; }, fromTo: function(){ return _tl; }, set: function(){},
                timeline: function(){ return _tl; },
                matchMedia: function(){ return { add: function(){}, revert: function(){} }; },
                context: function(){ return { revert: function(){} }; }
            };
        }
        window.ScrollTrigger = window.ScrollTrigger || { create: function(){ return { kill: function(){} }; }, refresh: function(){}, getAll: function(){ return []; }, getById: function(){ return null; } };
        window.ScrollSmoother = window.ScrollSmoother || { create: function(){ return null; }, get: function(){ return null; } };
        window.SplitText = window.SplitText || function() { return { chars: [], words: [], lines: [], revert: function(){} }; };
        window.Swiper = window.Swiper || function() { return { on: function(){}, destroy: function(){}, update: function(){}, slideTo: function(){}, params: {} }; };
        function applyAccessibilityLabels() {
            document.querySelectorAll('.wcf-arrow-prev:not([aria-label])').forEach(function(el) {
                el.setAttribute('aria-label', 'Previous slide');
            });
            document.querySelectorAll('.wcf-arrow-next:not([aria-label])').forEach(function(el) {
                el.setAttribute('aria-label', 'Next slide');
            });
            document.querySelectorAll('a.e-paragraph-link-base, p#fotter a').forEach(function(el) {
                var txt = (el.textContent || '').trim();
                var hasAltImg = el.querySelector('img[alt]:not([alt=""])');
                var label = '';
                if (el.pathname) {
                    var slug = el.pathname.replace(/^\/+|\/+$/g, '').split('/').pop() || 'Link';
                    label = slug.replace(/[-_]+/g, ' ').replace(/\b\w/g, function(c) { return c.toUpperCase(); });
                }
                if (!txt && !hasAltImg) {
                    var next = el.nextElementSibling;
                    if (next && next.tagName === 'A') {
                        var nextTxt = (next.textContent || '').trim();
                        if (nextTxt) {
                            el.textContent = nextTxt;
                            next.remove();
                            txt = nextTxt;
                        }
                    } else if (label) {
                        el.textContent = label;
                        txt = label;
                    }
                }
                if (!el.getAttribute('aria-label') && (label || txt)) {
                    el.setAttribute('aria-label', label || txt);
                }
            });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applyAccessibilityLabels);
        } else {
            applyAccessibilityLabels();
        }
        window.addEventListener('load', function() {
            if (typeof window.Odometer === 'undefined') {
                document.querySelectorAll('.odometer[data-odometer-final]').forEach(function(el) {
                    var val = el.getAttribute('data-odometer-final');
                    if (val !== null && val !== '') { el.textContent = val; }
                });
            }
            applyAccessibilityLabels();
        });
        <?php endif; ?>
    })();
    </script>
    <?php
}, 1 );

function quanto_block_editor_assets( ) {
    // Add custom fonts to Gutenberg editor
    wp_enqueue_style( 'quanto-editor-fonts', get_theme_file_uri( '/assets/css/instrument-sans.css' ), array(), wp_get_theme()->get( 'Version' ) );
}

add_action( 'enqueue_block_editor_assets', 'quanto_block_editor_assets' );
 
function quanto_google_fonts() {
    // Return self-hosted Instrument Sans stylesheet URI
    return get_theme_file_uri( '/assets/css/instrument-sans.css' );
}

// Disable Elementor extra Google Fonts on front-end (keep normal when inside Elementor editor)
add_filter( 'elementor/frontend/print_google_fonts', function( $print ) {
    if ( is_admin() || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) ) {
        return $print;
    }
    return false;
} );

// Safety net: dequeue any elementor-gf-* handles on front-end
add_action( 'wp_enqueue_scripts', function() {
    if ( is_admin() || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) ) {
        return;
    }
    $extra_fonts = array(
        'elementor-gf-roboto',
        'elementor-gf-robotoslab',
        'elementor-gf-poppins',
        'elementor-gf-inter',
        'elementor-gf-rubik',
        'elementor-gf-manrope',
        'elementor-gf-instrumentsans',
    );
    foreach ( $extra_fonts as $font_handle ) {
        wp_dequeue_style( $font_handle );
        wp_deregister_style( $font_handle );
    }
}, 999 );

// Remove external Google Font prefetch/preconnect hints
add_filter( 'wp_resource_hints', function( $urls, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type || 'preconnect' === $relation_type ) {
        $urls = array_filter( $urls, function( $url ) {
            return ( false === strpos( $url, 'fonts.googleapis.com' ) && false === strpos( $url, 'fonts.gstatic.com' ) );
        } );
    }
    return $urls;
}, 10, 2 );

// Fix Easy-Login WooCommerce Font: Force font-display: swap to eliminate render blocking
add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'xoo-el-fonts' );
    wp_deregister_style( 'xoo-el-fonts' );

    $plugin_fonts_url = content_url( '/plugins/easy-login-woocommerce/assets/fonts/' );
    $easy_login_css = "@font-face {
        font-family: 'Easy-Login';
        src: url('{$plugin_fonts_url}Easy-Login.woff?oy4gsz') format('woff'),
             url('{$plugin_fonts_url}Easy-Login.ttf?oy4gsz') format('truetype');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }
    [class^=\"xoo-el-icon-\"], [class*=\" xoo-el-icon-\"] {
        font-family: 'Easy-Login' !important;
        speak: never;
        font-style: normal;
        font-weight: normal;
        font-variant: normal;
        text-transform: none;
        line-height: 1;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
    .xoo-el-icon-check-badge:before { content: \"\\e908\"; }
    .xoo-el-icon-check-circle:before { content: \"\\e909\"; }
    .xoo-el-icon-checkmark:before { content: \"\\e900\"; }
    .xoo-el-icon-eye:before { content: \"\\e901\"; }
    .xoo-el-icon-cross:before { content: \"\\e907\"; }
    .xoo-el-icon-spinner8:before { content: \"\\e981\"; }
    .xoo-el-icon-eye-blocked:before { content: \"\\e9d1\"; }
    .xoo-el-icon-cancel-circle:before { content: \"\\ea0d\"; }
    .xoo-el-icon-arrow-left2:before { content: \"\\ea40\"; }
    .xoo-el-icon-user-plus:before { content: \"\\e904\"; }
    .xoo-el-icon-user:before { content: \"\\e905\"; }
    .xoo-el-icon-checkmark1:before { content: \"\\e906\"; }
    .xoo-el-icon-notice:before { content: \"\\e902\"; }
    .xoo-el-icon-notice1:before { content: \"\\e903\"; }";

    wp_register_style( 'xoo-el-fonts', false );
    wp_enqueue_style( 'xoo-el-fonts' );
    wp_add_inline_style( 'xoo-el-fonts', $easy_login_css );
}, 999 );

/**
 * Lightweight Modal Trigger & Scroll Lock Controller + HTML Entity Decoder
 */
add_action( 'wp_footer', function() {
    ?>
    <script id="cmr-modal-controller-js">
    (function() {
        // Update Modal Headings & Texts
        function updateCMRModalTexts() {
            // Do not override headings while inside Elementor editor
            if (document.body && (document.body.classList.contains('elementor-editor-active') || document.body.classList.contains('elementor-editor-preview'))) {
                return;
            }

            var modalContainers = document.querySelectorAll(
                '.elementor-popup-modal, ' +
                '.elementor-7832, .elementor-7849, ' +
                '[data-elementor-id="7832"], [data-elementor-id="7849"], ' +
                '.dialog-widget-content, ' +
                '.dialog-lightbox-widget-content, ' +
                '.custom-subscribe-form, ' +
                '.dialog-widget, ' +
                '[data-elementor-type="popup"]'
            );


            // 3. Talk to Analyst modal heading -> "Request a Consultation"
            document.querySelectorAll(
                '.elementor-7637 .elementor-heading-title, ' +
                '[data-elementor-id="7637"] .elementor-heading-title, ' +
                '.elementor-element-b034026 .elementor-heading-title'
            ).forEach(function(el) {
                el.textContent = 'Request a Consultation';
            });

            modalContainers.forEach(function(modal) {
                try {
                    var walker = document.createTreeWalker(modal, NodeFilter.SHOW_TEXT, null, false);
                    var node;
                    while (node = walker.nextNode()) {
                        if (node.nodeValue && node.nodeValue.indexOf('CMR Pulse') !== -1) {
                            node.nodeValue = node.nodeValue.replace(/CMR Pulse/g, 'CMR GTM');
                        }
                    }
                } catch(e) {}

                modal.querySelectorAll('input[type="checkbox"]').forEach(function(input) {
                    if (input.value === 'CMR Pulse') {
                        input.value = 'CMR GTM';
                    }
                });

                // Restore missing icons in modal list items if empty
                modal.querySelectorAll('.elementor-icon-list-item').forEach(function(item) {
                    var iconSpan = item.querySelector('.elementor-icon-list-icon');
                    var textEl = item.querySelector('.elementor-icon-list-text');
                    if (!iconSpan || !textEl) return;
                    
                    var text = textEl.textContent.trim().toLowerCase();
                    if (!iconSpan.querySelector('svg') && !iconSpan.querySelector('i')) {
                        if (text.indexOf('key market') !== -1 || text.indexOf('trends') !== -1) {
                            iconSpan.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="12" viewBox="0 0 20 12" fill="none"><path d="M1.4 12L0 10.6L7.4 3.15L11.4 7.15L16.6 2H14V0H20V6H18V3.4L11.4 10L7.4 6L1.4 12Z" fill="white"></path></svg>';
                        } else if (text.indexOf('actionable') !== -1 || text.indexOf('insights') !== -1) {
                            iconSpan.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="20" viewBox="0 0 15 20" fill="none"><path d="M7.5 20C6.95 20 6.47917 19.8042 6.0875 19.4125C5.69583 19.0208 5.5 18.55 5.5 18H9.5C9.5 18.55 9.30417 19.0208 8.9125 19.4125C8.52083 19.8042 8.05 20 7.5 20ZM3.5 17V15H11.5V17H3.5ZM3.75 14C2.6 13.3167 1.6875 12.4 1.0125 11.25C0.3375 10.1 0 8.85 0 7.5C0 5.41667 0.729167 3.64583 2.1875 2.1875C3.64583 0.729167 5.41667 0 7.5 0C9.58333 0 11.3542 0.729167 12.8125 2.1875C14.2708 3.64583 15 5.41667 15 7.5C15 8.85 14.6625 10.1 13.9875 11.25C13.3125 12.4 12.4 13.3167 11.25 14H3.75ZM4.35 12H10.65C11.4 11.4667 11.9792 10.8083 12.3875 10.025C12.7958 9.24167 13 8.4 13 7.5C13 5.96667 12.4667 4.66667 11.4 3.6C10.3333 2.53333 9.03333 2 7.5 2C5.96667 2 4.66667 2.53333 3.6 3.6C2.53333 4.66667 2 5.96667 2 7.5C2 8.4 2.20417 9.24167 2.6125 10.025C3.02083 10.8083 3.6 11.4667 4.35 12Z" fill="white"></path></svg>';
                        } else if (text.indexOf('industry') !== -1 || text.indexOf('analysis') !== -1) {
                            iconSpan.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 20 18" fill="none"><path d="M0 18V0H10V4H20V18H0ZM2 16H4V14H2V16ZM2 12H4V10H2V12ZM2 8H4V6H2V8ZM2 4H4V2H2V4ZM6 16H8V14H6V16ZM6 12H8V10H6V12ZM6 8H8V6H6V8ZM6 4H8V2H6V4ZM10 16H18V6H10V8H12V10H10V12H12V14H10V16ZM14 10V8H16V10H14ZM14 14V12H16V14H14Z" fill="white"></path></svg>';
                        }
                    }
                });
            });
        }

        var updateCMRModalDebounce = null;
        function scheduleCMRModalUpdate() {
            if (updateCMRModalDebounce) return;
            updateCMRModalDebounce = requestAnimationFrame(function() {
                updateCMRModalDebounce = null;
                updateCMRModalTexts();
            });
        }

        /**
         * reCAPTCHA Timeout Fix:
         * The plugin's recaptchaCallback renders ALL captchas on page load, including those
         * inside hidden Elementor popup containers (display:none). Google's API times out
         * trying to initialize iframes inside zero-size hidden elements.
         *
         * Fix: Override recaptchaCallback to temporarily detach hidden-popup captchas from
         * the DOM before the plugin renders, mark them 'data-cmr-deferred', then re-attach.
         * They get rendered properly only when the popup opens via cmrInitRecaptchas().
         */
        (function cmrPatchRecaptcha() {
            // This runs in wp_footer priority 999, after footer scripts (priority 20)
            // so window.recaptchaCallback is already defined by the plugin.
            var _orig = window.recaptchaCallback;
            if (typeof _orig !== 'function') return;

            window.recaptchaCallback = function() {
                // Find captchas inside hidden popup containers
                var detached = [];
                var forms = document.getElementsByTagName('form');
                for (var i = 0; i < forms.length; i++) {
                    var captchas = forms[i].getElementsByClassName('wpcf7-recaptcha');
                    // Copy to array since we'll detach elements (live HTMLCollection mutates)
                    var captchaArr = Array.prototype.slice.call(captchas);
                    for (var j = 0; j < captchaArr.length; j++) {
                        var el = captchaArr[j];
                        if (!el.getAttribute('data-sitekey')) continue;
                        var popup = el.closest
                            ? el.closest('.elementor-popup-modal, .dialog-widget, [data-elementor-type="popup"]')
                            : null;
                        if (popup) {
                            var cs = window.getComputedStyle(popup);
                            if (cs.display === 'none' || popup.classList.contains('dialog-hidden')) {
                                // Temporarily remove from DOM so the plugin skips it
                                var placeholder = document.createComment('cmr-recaptcha-deferred');
                                if (el.parentNode) {
                                    el.parentNode.insertBefore(placeholder, el);
                                    el.parentNode.removeChild(el);
                                    el.setAttribute('data-cmr-deferred', 'true');
                                    detached.push({ el: el, ph: placeholder });
                                }
                            }
                        }
                    }
                }

                // Call original: only visible (non-popup) captchas remain in DOM now
                try { _orig(); } catch(e) {}

                // Re-attach deferred captchas to their original positions
                for (var k = 0; k < detached.length; k++) {
                    var item = detached[k];
                    if (item.ph.parentNode) {
                        item.ph.parentNode.insertBefore(item.el, item.ph);
                        item.ph.parentNode.removeChild(item.ph);
                    }
                }
            };

            // Reset our deferred captchas on form submit (plugin only resets its own tracked ones)
            document.addEventListener('wpcf7submit', function(event) {
                var s = event.detail && event.detail.status;
                if (s === 'spam' || s === 'mail_sent' || s === 'mail_failed') {
                    document.querySelectorAll('.wpcf7-recaptcha[data-cmr-rendered="true"]').forEach(function(rc) {
                        var wid = rc._grecaptchaWidgetId;
                        if (typeof grecaptcha !== 'undefined' && wid !== undefined && wid !== null) {
                            try { grecaptcha.reset(wid); } catch(e) {}
                        }
                    });
                }
            }, false);
        })();

        /**
         * Render deferred reCAPTCHA widgets inside a popup container.
         * Called after popup becomes visible so Google API can size the iframe correctly.
         */
        function cmrInitRecaptchas(container) {
            if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render !== 'function') return;

            var scope = container || document;
            var items = scope.querySelectorAll('.wpcf7-recaptcha');

            items.forEach(function(el) {
                // Skip if already rendered
                if (el.getAttribute('data-cmr-rendered') === 'true') return;
                if (el.querySelector('iframe')) return;

                var sitekey = el.getAttribute('data-sitekey');
                if (!sitekey) return;

                el.setAttribute('data-cmr-rendered', 'true');
                el.removeAttribute('data-cmr-deferred');

                var params = {
                    'sitekey': sitekey,
                    'type':     el.getAttribute('data-type'),
                    'size':     el.getAttribute('data-size')  || 'normal',
                    'theme':    el.getAttribute('data-theme') || 'light',
                    'align':    el.getAttribute('data-align'),
                    'badge':    el.getAttribute('data-badge'),
                    'tabindex': el.getAttribute('data-tabindex')
                };

                var cb = el.getAttribute('data-callback');
                if (cb && typeof window[cb] === 'function') params['callback'] = window[cb];

                var ecb = el.getAttribute('data-expired-callback');
                if (ecb && typeof window[ecb] === 'function') params['expired-callback'] = window[ecb];

                try {
                    var widgetId = grecaptcha.render(el, params);
                    el._grecaptchaWidgetId = widgetId;
                    el.setAttribute('data-widget-id', widgetId);
                } catch(e) {
                    // Render failed — restore deferred state for next popup open
                    el.removeAttribute('data-cmr-rendered');
                    el.setAttribute('data-cmr-deferred', 'true');
                }
            });
        }

        // Universal modal scroll lock checker (Event-driven, 0 CPU overhead)
        function checkActiveModals() {
            updateCMRModalTexts();
            var active = false;

            // Elementor Popups
            var elemModals = document.querySelectorAll('.dialog-widget.dialog-type-lightbox, .elementor-popup-modal');
            for (var i = 0; i < elemModals.length; i++) {
                var el = elemModals[i];
                if (el.style.display !== 'none' && !el.classList.contains('dialog-hidden') && window.getComputedStyle(el).display !== 'none') {
                    active = true;
                    break;
                }
            }

            // Bootstrap
            if (!active) {
                var bs = document.querySelectorAll('.modal.show');
                if (bs.length > 0) active = true;
            }

            // Magnific Popup
            if (!active) {
                var mfp = document.querySelectorAll('.mfp-wrap.mfp-ready');
                if (mfp.length > 0) active = true;
            }

            // CMR Review Modal
            if (!active) {
                var cr1 = document.getElementById('cmr-review-modal-overlay');
                if (cr1 && cr1.classList.contains('cmr-open')) active = true;
                var cr2 = document.getElementById('cmr-review-modal');
                if (cr2 && cr2.style.display === 'flex') active = true;
            }

            if (active) {
                document.documentElement.classList.add('cmr-modal-open');
                document.body.classList.add('cmr-modal-open');
            } else {
                document.documentElement.classList.remove('cmr-modal-open');
                document.body.classList.remove('cmr-modal-open');
            }
        }

        // Auto-decode any escaped HTML in process boxes (e.g. &lt;br&gt;&lt;a...&gt;)
        function fixProcessDescriptionHTML() {
            var descriptions = document.querySelectorAll('.process-description, .quanto-process-box p, .explore-sectors-track .sector-desc');
            descriptions.forEach(function(el) {
                var html = el.innerHTML;
                if (html.indexOf('&lt;') !== -1 || html.indexOf('&gt;') !== -1) {
                    var txt = document.createElement('textarea');
                    txt.innerHTML = html;
                    el.innerHTML = txt.value;
                }
            });
        }

        // Helper to extract popup ID from Elementor action URLs
        function extractPopupId(href) {
            if (!href) return null;
            try {
                var decoded = decodeURIComponent(href);
                var match = decoded.match(/settings=([A-Za-z0-9+/=]+)/);
                if (match && match[1]) {
                    var jsonStr = atob(match[1]);
                    var parsed = JSON.parse(jsonStr);
                    if (parsed && parsed.id) return parseInt(parsed.id);
                }
                var idMatch = decoded.match(/id["':=\s]+(\d+)/);
                if (idMatch && idMatch[1]) return parseInt(idMatch[1]);
            } catch(e) {}
            return null;
        }

        document.addEventListener('DOMContentLoaded', function() {
            fixProcessDescriptionHTML();

            // Function to close all modals cleanly
            function closeAllModals(e) {
                document.documentElement.classList.remove('cmr-modal-open');
                document.body.classList.remove('cmr-modal-open');
                
                if (typeof elementorProFrontend !== 'undefined' && elementorProFrontend.modules && elementorProFrontend.modules.popup) {
                    try {
                        elementorProFrontend.modules.popup.closePopup({}, e);
                    } catch(err) {}
                }

                document.querySelectorAll('.dialog-widget.dialog-type-lightbox, .elementor-popup-modal').forEach(function(el) {
                    el.style.display = 'none';
                    el.style.opacity = '0';
                });

                var crOverlay = document.getElementById('cmr-review-modal-overlay');
                if (crOverlay) crOverlay.classList.remove('cmr-open');
                var crModal = document.getElementById('cmr-review-modal');
                document.querySelectorAll('.cmr-keyboard-active').forEach(function(el) {
                    el.classList.remove('cmr-keyboard-active');
                });
                document.body.classList.remove('cmr-keyboard-active');

                setTimeout(checkActiveModals, 30);
            }

            // Function to open popup by ID cleanly and reliably
            function openPopup(id, triggerEl) {
                id = parseInt(id);
                if (!id) return;

                // Remove previous hide overrides on target popup
                var targets = document.querySelectorAll(
                    '.elementor-popup-modal[data-elementor-id="' + id + '"], ' +
                    '.dialog-widget[data-elementor-id="' + id + '"], ' +
                    '#elementor-popup-modal-' + id + ', ' +
                    '.elementor-' + id
                );
                targets.forEach(function(el) {
                    el.style.removeProperty('display');
                    el.style.removeProperty('opacity');
                    el.style.removeProperty('visibility');
                    el.scrollTop = 0;
                    el.classList.remove('cmr-keyboard-active');
                });
                document.body.classList.remove('cmr-keyboard-active');

                var opened = false;
                if (typeof elementorProFrontend !== 'undefined' && elementorProFrontend.modules) {
                    // Primary: popup.showPopup is the most reliable method and supports re-opening
                    if (elementorProFrontend.modules.popup) {
                        try {
                            elementorProFrontend.modules.popup.showPopup({ id: id, toggle: false });
                            opened = true;
                        } catch(err) {
                            console.error(err);
                        }
                    }
                    // Fallback: actionHash (can silently fail on re-open)
                    if (!opened && elementorProFrontend.modules.actionHash) {
                        try {
                            var actionUrl = 'elementor-action:action=popup:open&settings=' + btoa(JSON.stringify({ id: id.toString(), toggle: false }));
                            elementorProFrontend.modules.actionHash.runAction(actionUrl);
                            opened = true;
                        } catch(err) {}
                    }
                }

                if (window.jQuery) {
                    try {
                        window.jQuery(document).trigger('elementor/popup/show', [{ id: id }]);
                    } catch(e) {}
                }

                var modal = document.querySelector('#elementor-popup-modal-' + id) || document.querySelector('.elementor-' + id + '.elementor-location-popup');
                if (modal) {
                    var dialogWidget = modal.closest('.dialog-widget') || modal;
                    dialogWidget.style.setProperty('display', 'flex', 'important');
                    dialogWidget.style.setProperty('opacity', '1', 'important');
                    dialogWidget.style.setProperty('visibility', 'visible', 'important');
                    dialogWidget.style.setProperty('z-index', '999999', 'important');
                }

                document.documentElement.classList.add('cmr-modal-open');
                document.body.classList.add('cmr-modal-open');
                setTimeout(checkActiveModals, 50);
            }

            // Expose globally so onclick handlers can call it directly
            window.cmrOpenPopup = openPopup;
            window.cmrCloseAllModals = closeAllModals;

            // Helper: Setup Hero CTAs ("Explore Insights" scroll & "Connect with us" popup)
            function initHeroCTAButtons() {
                var talkButtons = document.querySelectorAll(
                    '.talk-btn .elementor-button-text, ' +
                    '.elementor-element-d2bb779 .elementor-button-text, ' +
                    '.elementor-element-ecd03c0 .elementor-button-text, ' +
                    '#smooth-content .talk-btn .elementor-button-text, ' +
                    '.hero .btn-outline'
                );
                
                talkButtons.forEach(function(btnText) {
                    var txt = btnText.textContent.trim().toLowerCase();
                    if (txt.includes('talk to') || txt.includes('analyst') || txt.includes('download latest report')) {
                        // Check if it's not the main header button
                        var inHeader = btnText.closest('header, [data-elementor-type="header"], #quanto-header-desktop');
                        if (!inHeader) {
                            btnText.textContent = 'Connect with us';
                        }
                    }
                });

                document.querySelectorAll('.elementor-button-text').forEach(function(btnText) {
                    var inHeader = btnText.closest('header, [data-elementor-type="header"], #quanto-header-desktop');
                    if (inHeader) return;
                    var txt = btnText.textContent.trim().toLowerCase();
                    if (txt === 'talk to our analyst' || txt === 'talk to analyst') {
                        btnText.textContent = 'Connect with us';
                    }
                });
            }

            // Helper: Replace unicode arrow on Submit buttons with the exact Talk to Analyst SVG arrow icon
            function fixSubmitButtonArrows() {
                var svgHTML = '<svg class="cmr-arrow-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none" style="display:inline-block; vertical-align:middle; margin-left:6px; width:15px; height:13px;"><path d="M2.04895 4.52205V3.54978C2.07104 3.12993 2.4025 2.79848 2.80025 2.79848L11.396 2.77638C11.8159 2.79848 12.1473 3.12993 12.1473 3.52768V12.1455C12.1473 12.5433 11.8159 12.8747 11.396 12.8968H10.4237C10.0039 12.8747 9.67244 12.5433 9.65035 12.1234L9.78293 6.90853L3.44106 13.2504C3.1317 13.5598 2.68976 13.5598 2.3804 13.2504L1.6733 12.5433C1.38603 12.256 1.36394 11.792 1.6733 11.4826L8.01516 5.14077L2.82234 5.29545C2.4025 5.27335 2.04895 4.96399 2.04895 4.52205Z" fill="currentColor"></path></svg>';

                // 1. Check all buttons with unicode arrow
                var buttons = document.querySelectorAll(
                    'button[type="submit"], ' +
                    '.elementor-field-type-submit button, ' +
                    '.elementor-button[type="submit"], ' +
                    '.wpcf7-submit, ' +
                    'button.cmr-arrow-fixed, ' +
                    '.custom-consultation-form button, ' +
                    '.elementor-button'
                );

                buttons.forEach(function(btn) {
                    if (btn.classList.contains('cmr-arrow-fixed')) return;

                    var textWrapper = btn.querySelector('.elementor-button-text') || btn.querySelector('span') || btn;
                    var fullText = (textWrapper.textContent || '').trim();

                    if (fullText.includes('↗') || fullText.includes('\u2197') || fullText.includes('&#8599;') || fullText.includes('&#x2197;')) {
                        var cleanText = fullText.replace(/[↗\u2197]/g, '').trim();

                        var existingIcon = btn.querySelector('.elementor-button-icon, i, svg:not(.cmr-arrow-icon)');
                        if (existingIcon) {
                            existingIcon.remove();
                        }

                        if (textWrapper !== btn) {
                            textWrapper.textContent = cleanText;
                        } else {
                            btn.textContent = cleanText;
                        }

                        if (!btn.querySelector('.cmr-arrow-icon')) {
                            var iconSpan = document.createElement('span');
                            iconSpan.className = 'elementor-button-icon cmr-button-icon-arrow';
                            iconSpan.style.display = 'inline-flex';
                            iconSpan.style.alignItems = 'center';
                            iconSpan.style.marginLeft = '6px';
                            iconSpan.innerHTML = svgHTML;

                            var contentWrap = btn.querySelector('.elementor-button-content-wrapper') || btn;
                            contentWrap.appendChild(iconSpan);
                        }

                        btn.classList.add('cmr-arrow-fixed');
                    }
                });

                // 2. Check input[type="submit"]
                document.querySelectorAll('input[type="submit"]').forEach(function(input) {
                    if (input.classList.contains('cmr-arrow-fixed')) return;
                    var val = input.value || '';
                    if (val.includes('↗') || val.includes('\u2197')) {
                        var btn = document.createElement('button');
                        btn.type = 'submit';
                        btn.className = input.className + ' cmr-arrow-fixed';
                        if (input.id) btn.id = input.id;
                        if (input.name) btn.name = input.name;
                        var cleanVal = val.replace(/[↗\u2197]/g, '').trim();
                        btn.innerHTML = '<span class="elementor-button-content-wrapper" style="display:inline-flex; align-items:center; justify-content:center;"><span class="elementor-button-text">' + cleanVal + '</span> <span class="cmr-button-icon-arrow" style="display:inline-flex; align-items:center; margin-left:6px;">' + svgHTML + '</span></span>';
                        input.parentNode.replaceChild(btn, input);
                    }
                });
            }

            // Helper: Ensure "More Details" links always have the diagonal arrow SVG icon
            function fixMoreDetailsArrows() {
                var arrowSvg = '<svg class="cmr-wwt-arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="11" viewBox="0 0 16 14" fill="none" style="display:inline-block; vertical-align:middle; margin-left:6px;"><path d="M2.04895 4.52205V3.54978C2.07104 3.12993 2.4025 2.79848 2.80025 2.79848L11.396 2.77638C11.8159 2.79848 12.1473 3.12993 12.1473 3.52768V12.1455C12.1473 12.5433 11.8159 12.8747 11.396 12.8968H10.4237C10.0039 12.8747 9.67244 12.5433 9.65035 12.1234L9.78293 6.90853L3.44106 13.2504C3.1317 13.5598 2.68976 13.5598 2.3804 13.2504L1.6733 12.5433C1.38603 12.256 1.36394 11.792 1.6733 11.4826L8.01516 5.14077L2.82234 5.29545C2.4025 5.27335 2.04895 4.96399 2.04895 4.52205Z" fill="currentColor"></path></svg>';

                document.querySelectorAll('.cmr-wwt-card-link, .ez-card-link').forEach(function(link) {
                    if (!link.querySelector('svg')) {
                        link.insertAdjacentHTML('beforeend', ' ' + arrowSvg);
                    }
                });
            }

            initHeroCTAButtons();
            fixSubmitButtonArrows();
            fixMoreDetailsArrows();
            setTimeout(initHeroCTAButtons, 400);
            setTimeout(fixSubmitButtonArrows, 400);
            setTimeout(fixMoreDetailsArrows, 400);
            setTimeout(initHeroCTAButtons, 1200);
            setTimeout(fixSubmitButtonArrows, 1200);
            setTimeout(fixMoreDetailsArrows, 1200);
            setTimeout(fixSubmitButtonArrows, 2500);
            setTimeout(fixMoreDetailsArrows, 2500);

            // MutationObserver to catch dynamically rendered popups/forms
            if (window.MutationObserver) {
                var observer = new MutationObserver(function() {
                    fixSubmitButtonArrows();
                    fixMoreDetailsArrows();
                });
                observer.observe(document.body, { childList: true, subtree: true });
            }

            // Unified click handler for all popups & hero CTAs
            document.body.addEventListener('click', function(e) {
                // 1. Check for "Connect to Analyst" / "Connect with us" / Talk to Analyst CTA (open popup 7637)
                var connectTrigger = e.target.closest('.talk-btn, .elementor-element-d2bb779, .elementor-element-ecd03c0, .custom-talk-analyst-btn, [data-popup-id="7637"], .open-popup');
                if (!connectTrigger) {
                    var btnEl = e.target.closest('.elementor-button, button, a');
                    if (btnEl) {
                        var bTxt = (btnEl.textContent || '').trim().toLowerCase();
                        if (bTxt.includes('connect to analyst') || bTxt.includes('talk to analyst') || bTxt.includes('connect with us') || bTxt.includes('talk to our analyst')) {
                            connectTrigger = btnEl;
                        }
                    }
                }

                if (connectTrigger) {
                    var inHeader = connectTrigger.closest('header, [data-elementor-type="header"], #quanto-header-desktop');
                    if (!inHeader) {
                        e.preventDefault();
                        e.stopPropagation();
                        openPopup(7637, connectTrigger);
                        return;
                    }
                }

                // 2. Check for "Explore Insights" CTA (smooth scroll to Latest Insights)
                var exploreTrigger = e.target.closest('.elementor-element-37736ef, .elementor-element-b44d429 .download-btn, .elementor-element-758e182 .download-btn, .hero .download-btn');
                if (!exploreTrigger) {
                    var btnEl2 = e.target.closest('.elementor-button, button, a');
                    if (btnEl2 && !btnEl2.classList.contains('open-popup') && !btnEl2.hasAttribute('data-popup-id') && !btnEl2.classList.contains('cmr-cta-btn')) {
                        var bTxt2 = (btnEl2.textContent || '').trim().toLowerCase();
                        if (bTxt2.includes('explore insights') || bTxt2.includes('explore all insights')) {
                            exploreTrigger = btnEl2;
                        }
                    }
                }

                if (exploreTrigger && !exploreTrigger.classList.contains('open-popup') && !exploreTrigger.hasAttribute('data-popup-id')) {
                    var inHeader2 = exploreTrigger.closest('header, [data-elementor-type="header"], #quanto-header-desktop');
                    if (!inHeader2) {
                        e.preventDefault();
                        e.stopPropagation();

                        var targetSection = document.getElementById('overview') ||
                                            document.getElementById('insights') ||
                                            document.getElementById('latest-insights') ||
                                            document.querySelector('.cmr-latest-section') ||
                                            document.querySelector('.cmr-industry-intel-section') ||
                                            document.querySelector('.cmr-vpi-section') ||
                                            document.querySelector('.cmr-mui-section');

                        if (!targetSection) {
                            var allHeadings = Array.from(document.querySelectorAll('h1, h2, h3, h4, .elementor-heading-title'));
                            var matchHeading = allHeadings.find(function(h) {
                                var t = h.textContent.toLowerCase();
                                return t.includes('latest insights') || t.includes('expert viewpoints') || t.includes('latest industry');
                            });
                            if (matchHeading) {
                                targetSection = matchHeading.closest('.elementor-section, .elementor-element, section, .e-con') || matchHeading;
                            }
                        }

                        if (targetSection) {
                            var headerOffset = 80;
                            var wpAdminBar = document.getElementById('wpadminbar');
                            if (wpAdminBar) headerOffset += wpAdminBar.offsetHeight;
                            var elPosition = targetSection.getBoundingClientRect().top + window.pageYOffset;
                            var offsetPosition = elPosition - headerOffset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                        return;
                    }
                }

                // 3. Check if clicked element or parent is a popup trigger
                var trigger = e.target.closest(
                    'a[href*="popup:open"], a[href*="elementor-action"], ' +
                    '.open-report-popup, .slide-cta-button, [href="#open-report-popup"], ' +
                    '.open-popup, .custom-talk-analyst-btn, [href="#open-popup"], ' +
                    '[data-elementor-open-popup], [data-popup-id]'
                );

                if (trigger) {
                    var href = trigger.getAttribute('href') || '';
                    var popupId = null;

                    if (trigger.classList.contains('open-report-popup') || trigger.classList.contains('slide-cta-button') || href === '#open-report-popup') {
                        popupId = 7758;
                    } else if (trigger.classList.contains('open-popup') || trigger.classList.contains('custom-talk-analyst-btn') || href === '#open-popup') {
                        popupId = 7637;
                    } else if (trigger.getAttribute('data-popup-id')) {
                        popupId = parseInt(trigger.getAttribute('data-popup-id'));
                    } else if (href.indexOf('7832') !== -1) {
                        popupId = 7832;
                    } else if (href.indexOf('7849') !== -1) {
                        popupId = 7849;
                    } else {
                        popupId = extractPopupId(href);
                    }

                    if (popupId) {
                        e.preventDefault();
                        e.stopPropagation();
                        openPopup(popupId, trigger);
                        return;
                    }
                }

                // 4. Handle close button click
                var closeBtn = e.target.closest('.dialog-close-button, .dialog-lightbox-close-button, .btn-close, .mfp-close, #cmr-close-review-modal, #cmr-review-modal-close');
                if (closeBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeAllModals(e);
                    return;
                }

                // 5. Close on clicking backdrop (outside dialog content)
                if (e.target.classList.contains('dialog-type-lightbox') || e.target.classList.contains('dialog-widget') || e.target.classList.contains('dialog-backdrop') || e.target.id === 'cmr-review-modal-overlay') {
                    e.preventDefault();
                    closeAllModals(e);
                }
            });

            // Instant ESC key close
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' || e.keyCode === 27) {
                    closeAllModals(e);
                }
            });

            // Event hooks for Elementor & Bootstrap
            if (window.jQuery) {
                jQuery(document).on('elementor/popup/show', checkActiveModals);
                jQuery(document).on('elementor/popup/hide', function() {
                    checkActiveModals();
                });
                jQuery(document).on('shown.bs.modal show.bs.modal', checkActiveModals);
                jQuery(document).on('hidden.bs.modal hide.bs.modal', function() {
                    checkActiveModals();
                });
            }

            var keyboardBlurTimeout = null;

            // Auto scroll focused input into viewport above mobile virtual keyboard
            document.addEventListener('focusin', function(e) {
                if (window.innerWidth <= 768) {
                    var target = e.target;
                    if (target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.tagName === 'SELECT')) {
                        var modal = target.closest('.dialog-widget, .elementor-popup-modal, .modal, #cmr-review-modal, #cmr-review-modal-overlay');
                        if (modal) {
                            clearTimeout(keyboardBlurTimeout);
                            modal.classList.add('cmr-keyboard-active');
                            document.body.classList.add('cmr-keyboard-active');
                            setTimeout(function() {
                                try {
                                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                } catch(err) {
                                    target.scrollIntoView(false);
                                }
                            }, 280);
                        }
                    }
                }
            }, true);

            // Restore Center Alignment when input loses focus (smooth recenter)
            document.addEventListener('focusout', function(e) {
                if (window.innerWidth <= 768) {
                    var target = e.target;
                    if (target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.tagName === 'SELECT')) {
                        keyboardBlurTimeout = setTimeout(function() {
                            var activeEl = document.activeElement;
                            var stillInInput = activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA' || activeEl.tagName === 'SELECT');
                            if (!stillInInput) {
                                document.querySelectorAll('.cmr-keyboard-active').forEach(function(el) {
                                    el.classList.remove('cmr-keyboard-active');
                                    try {
                                        el.scrollTo({ top: 0, behavior: 'smooth' });
                                    } catch(err) {
                                        el.scrollTop = 0;
                                    }
                                });
                                document.body.classList.remove('cmr-keyboard-active');
                            }
                        }, 200);
                    }
                }
            }, true);

            if (window.visualViewport) {
                window.visualViewport.addEventListener('resize', function() {
                    if (window.innerWidth <= 768) {
                        var activeEl = document.activeElement;
                        if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA' || activeEl.tagName === 'SELECT')) {
                            var modal = activeEl.closest('.dialog-widget, .elementor-popup-modal, .modal, #cmr-review-modal, #cmr-review-modal-overlay');
                            if (modal) {
                                modal.classList.add('cmr-keyboard-active');
                                document.body.classList.add('cmr-keyboard-active');
                                setTimeout(function() {
                                    try {
                                        activeEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    } catch(err) {}
                                }, 100);
                            }
                        }
                    }
                });
            }

            checkActiveModals();
            updateCMRModalTexts();

            // Hook into Elementor popup show event
            if (typeof jQuery !== 'undefined') {
                jQuery(document).on('elementor/popup/show', function(evt, popupData) {
                    updateCMRModalTexts();
                    checkActiveModals();

                    // Resolve the popup container that just became visible
                    var popupId = popupData && popupData.id ? popupData.id : null;
                    var popup = null;
                    if (popupId) {
                        popup = document.querySelector('.elementor-popup-modal[data-elementor-id="' + popupId + '"]') ||
                                document.querySelector('[data-elementor-id="' + popupId + '"]') ||
                                document.querySelector('.elementor-' + popupId);
                    }
                    if (!popup) {
                        // Fallback: first visible popup
                        var allPopups = document.querySelectorAll('.elementor-popup-modal, .dialog-widget.dialog-type-lightbox');
                        for (var pi = 0; pi < allPopups.length; pi++) {
                            var p = allPopups[pi];
                            if (p.style.display !== 'none' && window.getComputedStyle(p).display !== 'none') {
                                popup = p;
                                break;
                            }
                        }
                    }

                    // Step 1: Render any deferred (unrendered) captcha in this popup
                    if (popup) {
                        setTimeout(function() { cmrInitRecaptchas(popup); }, 150);
                    }

                    // Step 2: Reset already-rendered captchas so user gets a fresh widget
                    setTimeout(function() {
                        var scope = popup || document;
                        scope.querySelectorAll('.wpcf7-recaptcha[data-cmr-rendered="true"]').forEach(function(rc) {
                            var wid = rc._grecaptchaWidgetId;
                            if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.reset === 'function') {
                                try {
                                    if (wid !== null && wid !== undefined) {
                                        grecaptcha.reset(wid);
                                    } else {
                                        grecaptcha.reset();
                                    }
                                } catch(err) {}
                            }
                        });
                    }, 300);
                });
            }

            window.addEventListener('load', function() {
                updateCMRModalTexts();
                checkActiveModals();
            });

            // Global Accessible Button Name Enforcer (Lighthouse Accessibility 100%)
            function cmrEnsureButtonAccessibleNames() {
                var buttons = document.querySelectorAll('button');
                buttons.forEach(function(btn) {
                    var ariaLabel = btn.getAttribute('aria-label');
                    if (ariaLabel && ariaLabel.trim().length > 0) return;
                    var ariaLabelledBy = btn.getAttribute('aria-labelledby');
                    if (ariaLabelledBy && ariaLabelledBy.trim().length > 0) return;
                    var title = btn.getAttribute('title');
                    if (title && title.trim().length > 0) {
                        btn.setAttribute('aria-label', title.trim());
                        return;
                    }
                    var text = (btn.innerText || btn.textContent || '').trim();
                    if (text.length > 0) return;

                    var cls = (btn.className || '') + ' ' + (btn.id || '');
                    if (/menu|toggle|hamburger/i.test(cls)) {
                        btn.setAttribute('aria-label', 'Toggle Menu');
                    } else if (/search|magnif/i.test(cls) || btn.querySelector('i.ri-search-line, i.fa-magnifying-glass, svg.search-icon, .cmr-vp-hero-search-btn')) {
                        btn.setAttribute('aria-label', 'Search');
                    } else if (/close|xmark|cancel/i.test(cls) || btn.querySelector('i.ri-close-line, i.fa-xmark')) {
                        btn.setAttribute('aria-label', 'Close');
                    } else if (/prev/i.test(cls)) {
                        btn.setAttribute('aria-label', 'Previous');
                    } else if (/next/i.test(cls)) {
                        btn.setAttribute('aria-label', 'Next');
                    } else if (/remove|trash|delete/i.test(cls)) {
                        btn.setAttribute('aria-label', 'Remove');
                    } else if (btn.type === 'submit') {
                        btn.setAttribute('aria-label', 'Submit');
                    } else {
                        btn.setAttribute('aria-label', 'Action');
                    }
                });
            }

            // Global Image Alt Enforcer (Lighthouse Accessibility 100%)
            function cmrEnsureImageAltAttributes() {
                var images = document.querySelectorAll('img:not([alt])');
                images.forEach(function(img) {
                    var src = img.getAttribute('src') || '';
                    var cls = img.className || '';
                    if (/arrow|symbol|icon/i.test(src) || /arrow|symbol|icon/i.test(cls)) {
                        img.setAttribute('alt', 'Arrow');
                        img.setAttribute('aria-hidden', 'true');
                    } else if (/logo/i.test(src) || /logo/i.test(cls)) {
                        img.setAttribute('alt', 'Logo');
                    } else {
                        img.setAttribute('alt', '');
                    }
                });
            }

            // Global Accessible Link Name Enforcer (Lighthouse Accessibility 100%)
            function cmrEnsureLinkAccessibleNames() {
                var links = document.querySelectorAll('a');
                links.forEach(function(link) {
                    var ariaLabel = link.getAttribute('aria-label');
                    if (ariaLabel && ariaLabel.trim().length > 0) return;
                    var ariaLabelledBy = link.getAttribute('aria-labelledby');
                    if (ariaLabelledBy && ariaLabelledBy.trim().length > 0) return;
                    var title = link.getAttribute('title');
                    if (title && title.trim().length > 0) {
                        link.setAttribute('aria-label', title.trim());
                        return;
                    }
                    var text = (link.innerText || link.textContent || '').trim();
                    if (text.length > 0) return;

                    var img = link.querySelector('img');
                    if (img) {
                        var alt = img.getAttribute('alt');
                        if (alt && alt.trim().length > 0) return;
                    }

                    var href = link.getAttribute('href') || '';
                    var innerHtml = link.innerHTML || '';
                    var label = '';

                    if (/youtube/i.test(href) || /fa-youtube/i.test(innerHtml)) {
                        label = 'YouTube';
                    } else if (/linkedin/i.test(href) || /fa-linkedin/i.test(innerHtml)) {
                        label = 'LinkedIn';
                    } else if (/facebook/i.test(href) || /fa-facebook/i.test(innerHtml)) {
                        label = 'Facebook';
                    } else if (/twitter|x\.com|xfotter/i.test(href) || /twitter|x\.com|xfotter/i.test(innerHtml)) {
                        label = 'X (Twitter)';
                    } else if (/instagram/i.test(href) || /fa-instagram/i.test(innerHtml)) {
                        label = 'Instagram';
                    } else if (/careers/i.test(href)) {
                        label = 'Careers';
                    } else if (/enterprise-connect/i.test(href)) {
                        label = 'Enterprise Connect';
                    } else if (/smb-connect/i.test(href)) {
                        label = 'SMB Connect';
                    } else if (/channel-connect/i.test(href)) {
                        label = 'Channel Connect';
                    } else if (/research-reports/i.test(href)) {
                        label = 'Research Reports';
                    } else if (/market-updates/i.test(href)) {
                        label = 'Market Updates';
                    } else if (/viewpoints/i.test(href)) {
                        label = 'Viewpoints';
                    } else if (/contact/i.test(href)) {
                        label = 'Contact Us';
                    } else if (/about/i.test(href)) {
                        label = 'About Us';
                    } else if (href.indexOf('mailto:') === 0) {
                        label = 'Email: ' + href.replace('mailto:', '');
                    } else if (href.indexOf('tel:') === 0) {
                        label = 'Phone: ' + href.replace('tel:', '');
                    } else {
                        var path = href.replace(/^https?:\/\/[^\/]+/i, '').replace(/[?#].*$/, '').replace(/^\/+|\/+$/g, '');
                        if (path) {
                            var segs = path.split('/');
                            var lastSeg = segs[segs.length - 1];
                            label = lastSeg.replace(/[-_]/g, ' ').replace(/\b\w/g, function(l){ return l.toUpperCase(); });
                        } else {
                            label = 'Learn more';
                        }
                    }

                    link.setAttribute('aria-label', label);
                    if (img && (!img.getAttribute('alt') || img.getAttribute('alt').trim().length === 0)) {
                        img.setAttribute('alt', label);
                    }
                });
            }

            // Global Main Landmark Enforcer (Lighthouse Accessibility 100%)
            function cmrEnsureMainLandmark() {
                if (document.querySelector('main, [role="main"]')) return;
                var mainTarget = document.querySelector('.elementor[data-elementor-type="wp-page"], .elementor[data-elementor-type="page"], #smooth-content, .site-content, .blog-page-sec, .quanto-page-section');
                if (mainTarget) {
                    mainTarget.setAttribute('role', 'main');
                }
            }

            cmrEnsureButtonAccessibleNames();
            cmrEnsureImageAltAttributes();
            cmrEnsureLinkAccessibleNames();
            cmrEnsureMainLandmark();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    cmrEnsureButtonAccessibleNames();
                    cmrEnsureImageAltAttributes();
                    cmrEnsureLinkAccessibleNames();
                    cmrEnsureMainLandmark();
                });
            }
            window.addEventListener('load', function() {
                cmrEnsureButtonAccessibleNames();
                cmrEnsureImageAltAttributes();
                cmrEnsureLinkAccessibleNames();
                cmrEnsureMainLandmark();
            });
        });
    })();
    </script>
    <?php
}, 999 );
